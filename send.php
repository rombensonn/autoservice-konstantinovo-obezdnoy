<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$allowedServices = [
    'Кузовной ремонт',
    'Покраска',
    'Диагностика',
    'Электрика',
    'ТО / масло / фильтры',
    'Двигатель',
    'Ходовая',
    'Тормоза',
    'Кондиционер',
    'КПП / сцепление',
    'Другое',
];

function respond(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function clean_string(string $value, int $maxLength): string
{
    $value = trim($value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = strip_tags($value);
    if (safe_strlen($value) > $maxLength) {
        $value = safe_substr($value, 0, $maxLength);
    }
    return $value;
}

function safe_strlen(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function safe_substr(string $value, int $start, int $length): string
{
    return function_exists('mb_substr') ? mb_substr($value, $start, $length, 'UTF-8') : substr($value, $start, $length);
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

function rate_limit_or_fail(string $ip): void
{
    $dir = sys_get_temp_dir() . '/autoservice_leads_rate';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $key = preg_replace('/[^a-zA-Z0-9_.:-]/', '_', $ip);
    $file = $dir . '/' . $key . '.json';
    $now = time();
    $window = 900;
    $limit = 5;
    $hits = [];

    if (is_file($file)) {
        $raw = file_get_contents($file);
        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            $hits = array_filter($decoded, static fn ($ts) => is_int($ts) && $ts > $now - $window);
        }
    }

    if (count($hits) >= $limit) {
        respond(429, [
            'success' => false,
            'message' => 'Слишком много заявок. Попробуйте отправить форму немного позже.',
            'errors' => [],
        ]);
    }

    $hits[] = $now;
    file_put_contents($file, json_encode(array_values($hits)), LOCK_EX);
}

function normalize_phone_digits(string $phone): string
{
    return preg_replace('/\D+/', '', $phone) ?? '';
}

function is_valid_ru_phone(string $phone): bool
{
    $digits = normalize_phone_digits($phone);
    return (strlen($digits) === 11 && ($digits[0] === '7' || $digits[0] === '8'))
        || (strlen($digits) === 10 && $digits[0] === '9');
}

function append_csv(array $lead): void
{
    $dir = dirname(LEADS_CSV_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $isNew = !is_file(LEADS_CSV_PATH);
    $handle = fopen(LEADS_CSV_PATH, 'ab');
    if ($handle === false) {
        return;
    }

    if (flock($handle, LOCK_EX)) {
        if ($isNew) {
            fputcsv($handle, ['date', 'name', 'phone', 'car', 'service', 'message', 'preferred_time', 'page_url', 'ip', 'user_agent']);
        }
        fputcsv($handle, [
            $lead['date'],
            $lead['name'],
            $lead['phone'],
            $lead['car'],
            $lead['service'],
            $lead['message'],
            $lead['preferred_time'],
            $lead['page_url'],
            $lead['ip'],
            $lead['user_agent'],
        ]);
        flock($handle, LOCK_UN);
    }
    fclose($handle);
}

function send_email(array $lead): void
{
    if (!ENABLE_EMAIL || ADMIN_EMAIL === '') {
        return;
    }

    $subject = 'Новая заявка с сайта: ' . SITE_NAME;
    $body = "Дата: {$lead['date']}\n"
        . "Имя: {$lead['name']}\n"
        . "Телефон: {$lead['phone']}\n"
        . "Автомобиль: {$lead['car']}\n"
        . "Услуга: {$lead['service']}\n"
        . "Описание: {$lead['message']}\n"
        . "Удобное время: {$lead['preferred_time']}\n"
        . "Страница: {$lead['page_url']}\n"
        . "IP: {$lead['ip']}\n"
        . "User-Agent: {$lead['user_agent']}\n";

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . SITE_NAME . ' <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'example.ru') . '>',
    ];

    @mail(ADMIN_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}

function send_telegram(array $lead): void
{
    if (!ENABLE_TELEGRAM || TELEGRAM_BOT_TOKEN === '' || TELEGRAM_CHAT_ID === '' || !function_exists('curl_init')) {
        return;
    }

    $text = "Новая заявка с сайта\n"
        . "Имя: {$lead['name']}\n"
        . "Телефон: {$lead['phone']}\n"
        . "Авто: {$lead['car']}\n"
        . "Услуга: {$lead['service']}\n"
        . "Описание: {$lead['message']}\n"
        . "Время связи: {$lead['preferred_time']}";

    $ch = curl_init('https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_POSTFIELDS => [
            'chat_id' => TELEGRAM_CHAT_ID,
            'text' => $text,
            'disable_web_page_preview' => '1',
        ],
    ]);
    curl_exec($ch);
    curl_close($ch);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Метод не поддерживается.',
        'errors' => [],
    ]);
}

$name = clean_string((string) ($_POST['name'] ?? ''), 80);
$phone = clean_string((string) ($_POST['phone'] ?? ''), 40);
$car = clean_string((string) ($_POST['car'] ?? ''), 120);
$service = clean_string((string) ($_POST['service'] ?? ''), 80);
$message = clean_string((string) ($_POST['message'] ?? ''), 1000);
$preferredTime = clean_string((string) ($_POST['preferred_time'] ?? ''), 100);
$pageUrl = filter_var((string) ($_POST['page_url'] ?? ''), FILTER_SANITIZE_URL);
$honeypot = trim((string) ($_POST['honeypot'] ?? ''));
$startedAt = (int) ($_POST['form_started_at'] ?? 0);

if ($honeypot !== '' || ($startedAt > 0 && time() - $startedAt < 3)) {
    respond(400, [
        'success' => false,
        'message' => 'Заявка не отправлена. Попробуйте ещё раз.',
        'errors' => [],
    ]);
}

rate_limit_or_fail(client_ip());

$errors = [];
if (safe_strlen($name) < 2) {
    $errors['name'] = 'Укажите имя от 2 символов';
}
if (!is_valid_ru_phone($phone)) {
    $errors['phone'] = 'Укажите корректный номер телефона';
}
if ($service === '' || !in_array($service, $allowedServices, true)) {
    $errors['service'] = 'Выберите услугу из списка';
}
if ($message !== '' && safe_strlen($message) > 1000) {
    $errors['message'] = 'Описание должно быть до 1000 символов';
}

if ($errors !== []) {
    respond(422, [
        'success' => false,
        'message' => 'Проверьте корректность заполнения формы.',
        'errors' => $errors,
    ]);
}

$lead = [
    'date' => date('Y-m-d H:i:s'),
    'name' => $name,
    'phone' => $phone,
    'car' => $car,
    'service' => $service,
    'message' => $message,
    'preferred_time' => $preferredTime,
    'page_url' => $pageUrl,
    'ip' => client_ip(),
    'user_agent' => clean_string((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 300),
];

append_csv($lead);
send_email($lead);
send_telegram($lead);

respond(200, [
    'success' => true,
    'message' => 'Заявка отправлена. Мы свяжемся с вами в ближайшее рабочее время.',
]);
