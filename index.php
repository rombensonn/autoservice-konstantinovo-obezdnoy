<?php
require_once __DIR__ . '/config.php';
$year = date('Y');
$services = ['Кузовной ремонт','Покраска','Диагностика','Электрика','ТО / масло / фильтры','Двигатель','Ходовая','Тормоза','Кондиционер','КПП / сцепление','Другое'];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Автосервис в Константиново — кузовной ремонт, диагностика и ТО</title>
    <meta name="description" content="Автосервис на Объездном тупике, вл1: кузовной ремонт, покраска, диагностика, ТО, ходовая, двигатель, электрика. Работаем ежедневно 08:00–21:00. Рейтинг 4,6 на Яндекс.Картах.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Автосервис в Константиново — кузовной ремонт, диагностика и ТО">
    <meta property="og:description" content="Стоимость и срок согласуем до начала работ. Ежедневно 08:00–21:00, предварительная запись.">
    <meta property="og:url" content="<?= htmlspecialchars(SITE_URL, ENT_QUOTES) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES) ?>">
    <meta property="og:image" content="<?= htmlspecialchars(SITE_URL, ENT_QUOTES) ?>/assets/img/hero-workshop.png">
    <link rel="canonical" href="<?= htmlspecialchars(SITE_URL, ENT_QUOTES) ?>/">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='10' fill='%230b0f14'/%3E%3Cpath d='M9 42h46l-5-15c-1-4-5-7-9-7H24c-4 0-8 2-10 6L9 42Z' fill='%23ffb13b'/%3E%3Cpath d='M16 42h34' stroke='%23f5f1e8' stroke-width='4'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="assets/css/style.css">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AutoRepair",
      "name": "Автосервис на Объездном тупике",
      "url": "<?= SITE_URL ?>",
      "sameAs": "<?= YANDEX_MAPS_URL ?>",
      "telephone": ["<?= PHONE_PRIMARY ?>", "<?= PHONE_SECONDARY ?>"],
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Объездной тупик, вл1",
        "addressLocality": "посёлок Государственного племенного завода Константиново",
        "addressCountry": "RU"
      },
      "openingHours": ["Mo-Su 08:00-21:00"],
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.6",
        "reviewCount": "15"
      }
    }
    </script>
</head>
<body>
<a class="skip-link" href="#main">К содержанию</a>
<header class="site-header" id="top">
    <div class="container header-inner">
        <a class="brand" href="#top" aria-label="Автосервис на Объездном тупике, перейти наверх">
            <span class="brand-mark" aria-hidden="true">СТО</span>
            <span class="brand-copy">
                <strong>Автосервис</strong>
                <small>Объездной тупик, вл1</small>
            </span>
        </a>
        <nav class="nav" id="main-nav" aria-label="Основная навигация">
            <a href="#services">Услуги</a>
            <a href="#process">Как работаем</a>
            <a href="#reviews">Отзывы</a>
            <a href="#contacts">Контакты</a>
        </nav>
        <div class="header-actions">
            <a class="phone-link" href="tel:+79185737166"><?= PHONE_PRIMARY ?></a>
            <a class="btn btn-compact" href="#lead-form" data-open-form>Записаться</a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Открыть меню"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>

<main id="main">
    <section class="hero">
        <picture class="hero-photo">
            <img src="assets/img/hero-workshop.png" alt="Индустриальный цех автосервиса с автомобилем на подъёмнике и рабочим светом">
        </picture>
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="container hero-grid">
            <div class="hero-content">
                <p class="eyebrow">Константиново / Объездной тупик, вл1</p>
                <h1>Автосервис в Константиново — кузовной ремонт, диагностика и ТО</h1>
                <p class="hero-text">Осмотрим автомобиль, согласуем фронт работ, стоимость и срок до начала ремонта. Работаем ежедневно с 08:00 до 21:00. Можно записаться заранее по телефону.</p>
                <div class="hero-actions">
                    <a class="btn" href="#lead-form" data-open-form>Записаться на ремонт</a>
                    <a class="btn btn-ghost" href="tel:+79185737166">Позвонить сейчас</a>
                </div>
                <div class="hero-badges" aria-label="Преимущества записи">
                    <span>Расчёт до начала работ</span>
                    <span>Кузов / сварка / покраска</span>
                    <span>Диагностика и ТО ежедневно</span>
                </div>
            </div>
            <aside class="hero-panel" aria-label="Краткая информация">
                <div class="panel-label">Пост приёмки</div>
                <dl class="metrics">
                    <div><dt>Рейтинг</dt><dd>4,6</dd><small>Яндекс.Карты</small></div>
                    <div><dt>Оценки</dt><dd>15</dd><small>14 отзывов</small></div>
                    <div><dt>График</dt><dd>08–21</dd><small>ежедневно</small></div>
                </dl>
                <div class="panel-address">
                    <span>Адрес</span>
                    <strong>Объездной тупик, вл1, Константиново</strong>
                </div>
                <a class="panel-route" href="<?= YANDEX_MAPS_URL ?>" target="_blank" rel="noopener">Построить маршрут</a>
            </aside>
        </div>
        <div class="hero-corner-note" aria-hidden="true">
            <span>WORKSHOP</span>
            <strong>08:00–21:00</strong>
        </div>
        <div class="hero-rail" aria-label="Основные направления">
            <span>Кузов</span><span>Покраска</span><span>Сварка</span><span>Диагностика</span><span>ТО</span><span>Двигатель</span><span>Ходовая</span>
        </div>
    </section>

    <section class="section section-light intro-proof">
        <div class="container proof-layout">
            <div class="proof-photo">
                <img src="assets/img/body-welding.png" alt="Работы по металлу и кузовному ремонту в индустриальном автосервисе">
            </div>
            <div class="proof-copy">
                <p class="eyebrow">Новый порядок ремонта</p>
                <h2>Сначала понятный фронт работ — потом ремонт без неприятных сюрпризов</h2>
                <p>Главная задача сайта и сервиса одинаковая: убрать неопределённость. Вы описываете проблему, мастер уточняет симптомы, автомобиль осматривают, а ремонт начинается после согласования.</p>
                <div class="signature-panel">
                    <strong>Главный принцип</strong>
                    <p>Сначала понятный фронт работ, затем ремонт. Без внезапного расширения задачи после разборки автомобиля.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-dark" id="services">
        <div class="container">
            <div class="section-head split-head">
                <div>
                    <p class="eyebrow">Быстрый выбор услуги</p>
                    <h2>Быстро выберите проблему и запишитесь без разбора сложных терминов</h2>
                </div>
                <p>Карточки собраны по реальным задачам водителя. Нажмите на нужное направление, и услуга подставится в форму заявки.</p>
            </div>
            <div class="service-grid">
                <?php
                $quick = [
                    ['01','Восстановить кузов и внешний вид','Вмятины, локальная покраска, бамперы, сварка и восстановление деталей.',['локальная покраска','удаление вмятин','бамперы','лонжероны'],'Кузовной ремонт'],
                    ['02','Найти ошибку и починить электрику','Ошибки по системам, генератор, стартер, фары и допоборудование.',['компьютерная диагностика','электрика','фары','парктроник'],'Диагностика'],
                    ['03','Пройти ТО без лишней суеты','Плановое обслуживание, замена расходников и комплектующие под заказ.',['масло','фильтры','сервисное обслуживание','запчасти'],'ТО / масло / фильтры'],
                    ['04','Убрать стуки, скрипы и проблемы с тормозами','Стуки, скрипы, тормоза, шаровые, амортизаторы и рулевое.',['ходовая','тормоза','шаровые','амортизаторы'],'Ходовая'],
                    ['05','Понять причину проблем с двигателем','Двигатель, ГРМ, ГБЦ, охлаждение, эндоскопия и раскоксовка.',['двигатель','ГРМ','ГБЦ','охлаждение'],'Двигатель'],
                    ['06','Вернуть комфорт в салоне и нормальный выхлоп','Заправка и ремонт кондиционера, выхлопная система, катализатор.',['кондиционер','выхлоп','катализатор'],'Кондиционер'],
                ];
                foreach ($quick as $item): ?>
                <article class="service-card">
                    <span class="card-index"><?= htmlspecialchars($item[0]) ?></span>
                    <h3><?= htmlspecialchars($item[1]) ?></h3>
                    <p><?= htmlspecialchars($item[2]) ?></p>
                    <ul>
                        <?php foreach ($item[3] as $work): ?><li><?= htmlspecialchars($work) ?></li><?php endforeach; ?>
                    </ul>
                    <a class="text-button" href="#lead-form" data-service="<?= htmlspecialchars($item[4]) ?>">Уточнить по этой услуге</a>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="service-note">
                <span>Не нашли свою проблему?</span>
                <p>Опишите симптомы в форме: мастер уточнит, с какого осмотра или диагностики лучше начать.</p>
                <a href="#lead-form" data-open-form>Перейти к заявке</a>
            </div>
        </div>
    </section>

    <section class="section section-metal">
        <div class="container feature-grid">
            <div class="feature-copy">
                <p class="eyebrow">Почему сюда обращаются</p>
                <h2>Вы заранее понимаете, за что платите и когда ждать автомобиль</h2>
                <p>Сайт не давит громкими обещаниями. Вместо этого показывает то, что важно перед ремонтом: согласование стоимости, сроки, отзывы, гарантию и удобную запись.</p>
            </div>
            <div class="benefit-grid">
                <article><span>01</span><h3>Цена не появляется только в конце ремонта</h3><p>Клиенты отмечают, что им сообщали диапазон стоимости и максимальный срок до начала работ.</p></article>
                <article><span>02</span><h3>Можно решить сложные кузовные повреждения</h3><p>В отзывах есть локальная покраска, удаление вмятин, вытяжка задней части и переварка лонжеронов.</p></article>
                <article><span>03</span><h3>Ошибки по системам не приходится угадывать</h3><p>Под клиента вызвали диагноста и устранили ошибки по системам автомобиля.</p></article>
                <article><span>04</span><h3>Машину стараются вернуть в согласованный срок</h3><p>Клиенты пишут, что забирали готовый автомобиль в согласованный срок.</p></article>
                <article><span>05</span><h3>Можно записаться после работы</h3><p>Можно обратиться после работы или заранее записаться на удобное время.</p></article>
                <article><span>06</span><h3>Условия ремонта и оплаты понятны заранее</h3><p>Указаны гарантия, карта, СБП, наличные и безналичный расчёт.</p></article>
            </div>
        </div>
    </section>

    <section class="section section-light" id="catalog">
        <div class="container catalog-layout">
            <div class="section-head sticky-head">
                <p class="eyebrow">Каталог работ</p>
                <h2>Все основные работы собраны по понятным разделам</h2>
                <p>Работаем с японскими, корейскими, европейскими, китайскими и отечественными легковыми автомобилями.</p>
                <img src="assets/img/diagnostics-station.png" alt="Диагностическое рабочее место в автосервисе">
            </div>
            <div class="accordion">
                <?php
                $catalog = [
                    ['Кузовной ремонт','Помогаем восстановить внешний вид и элементы кузова после повреждений или износа.',['кузовной ремонт','покраска автомобиля','локальная покраска','ремонт пластиковых бамперов','полировка','удаление вмятин','вытяжка задней части автомобиля','сварочные работы','переварка лонжеронов','антикор','ремонт автодеталей','ремонт дисков'],'Кузовной ремонт'],
                    ['Диагностика и электрика','Ищем ошибки по системам автомобиля и устраняем неисправности электрооборудования.',['компьютерная диагностика автомобиля','ремонт автоэлектрики','ремонт генераторов','ремонт стартеров','ремонт фар','установка парктроника','установка дополнительного оборудования','диагностика ошибок по системам автомобиля'],'Диагностика'],
                    ['Техническое обслуживание','Плановое обслуживание, которое помогает не доводить автомобиль до дорогого ремонта.',['замена масла','замена фильтров','базовое сервисное обслуживание','полное сервисное обслуживание','запчасти и комплектующие под заказ'],'ТО / масло / фильтры'],
                    ['Двигатель и система охлаждения','Работы по двигателю выполняются после осмотра и согласования фронта работ.',['ремонт двигателя','замена ГРМ','ремонт ГБЦ','эндоскопия двигателя','раскоксовка','ремонт системы охлаждения','ремонт карбюраторов'],'Двигатель'],
                    ['Ходовая, тормоза и рулевое','Диагностика и ремонт узлов, которые влияют на управляемость и безопасность.',['ремонт ходовой части','ремонт тормозной системы','ремонт шаровых опор','ремонт амортизаторов','ремонт гидроусилителя руля'],'Ходовая'],
                    ['КПП, РКПП и сцепление','Разбираемся с симптомами трансмиссии и согласуем ремонт после проверки.',['ремонт КПП','ремонт РКПП','ремонт сцепления'],'КПП / сцепление'],
                    ['Кондиционер и выхлоп','Обслуживание комфорта в салоне и работы выхлопной системы.',['заправка и ремонт автокондиционера','ремонт выхлопной системы','удаление катализаторов'],'Кондиционер'],
                ];
                foreach ($catalog as $i => $cat):
                    $panelId = 'catalog-panel-' . $i;
                    $buttonId = 'catalog-button-' . $i;
                ?>
                <article class="accordion-item">
                    <button class="accordion-trigger" id="<?= $buttonId ?>" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="<?= $panelId ?>">
                        <span><?= htmlspecialchars($cat[0]) ?></span><span aria-hidden="true">+</span>
                    </button>
                    <div class="accordion-panel" id="<?= $panelId ?>" role="region" aria-labelledby="<?= $buttonId ?>" <?= $i === 0 ? '' : 'hidden' ?>>
                        <p><?= htmlspecialchars($cat[1]) ?></p>
                        <ul class="tag-list">
                            <?php foreach ($cat[2] as $work): ?><li><?= htmlspecialchars($work) ?></li><?php endforeach; ?>
                        </ul>
                        <a class="btn btn-compact" href="#lead-form" data-service="<?= htmlspecialchars($cat[3]) ?>">Получить консультацию</a>
                    </div>
                </article>
                <?php endforeach; ?>
                <details class="brand-details">
                    <summary>Марки автомобилей</summary>
                    <p>Toyota, Lexus, Nissan, Mitsubishi, Mazda, Subaru, Honda, Suzuki, Kia, Hyundai, Renault, Volkswagen, Audi, BMW, Mercedes-Benz, Opel, Ford, Chevrolet, ŠKODA, Peugeot, Citroen, Volvo, Land Rover, MINI, Chery, Geely, Haval, Changan, EXEED, Great Wall, Lifan, отечественные автомобили, ВАЗ, Лада, УАЗ, ГАЗ и другие.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section section-dark process" id="process">
        <div class="container">
            <div class="section-head split-head">
                <div><p class="eyebrow">Как проходит обращение</p><h2>Ремонт идёт по шагам, которые согласуют с вами</h2></div>
                <p>Этот сценарий закрывает главный страх: автомобиль начнут ремонтировать без согласования, а цену назовут потом.</p>
            </div>
            <div class="steps">
                <article><b>01</b><h3>Вы быстро сообщаете о проблеме</h3><p>Вы оставляете заявку или звоните по телефону.</p></article>
                <article><b>02</b><h3>Мастер понимает симптомы до визита</h3><p>Мастер уточняет симптомы, марку авто и удобное время визита.</p></article>
                <article><b>03</b><h3>Причину ищут после осмотра</h3><p>Автомобиль осматривают, при необходимости проводят диагностику.</p></article>
                <article><b>04</b><h3>Стоимость и срок согласуют заранее</h3><p>До начала ремонта согласуют фронт работ, ориентир по цене и срокам.</p></article>
                <article><b>05</b><h3>Результат проверяют перед выдачей</h3><p>После выполнения работ автомобиль проверяют и передают клиенту.</p></article>
                <article><b>06</b><h3>Вы оплачиваете понятным способом</h3><p>Оплата удобным способом. По карточке сервиса указана гарантия.</p></article>
            </div>
        </div>
    </section>

    <section class="section section-reviews" id="reviews">
        <div class="container">
            <div class="section-head split-head">
                <div><p class="eyebrow">Отзывы</p><h2>Отзывы показывают, как здесь решают реальные задачи</h2></div>
                <p>Клиенты чаще всего отмечают понятный расчёт до начала работ, аккуратный кузовной ремонт, скорость и соблюдение сроков. Собрали несколько отзывов, которые помогают понять, чего ждать от сервиса.</p>
            </div>
            <div class="review-grid">
                <article><h3>Яночка Жукова</h3><p>Сообщили стоимость от-до и максимальный срок. Покрасили две детали, удалили вмятину и вытянули заднюю часть. Цена соответствовала заявленной.</p></article>
                <article><h3>Руслан Алескеров</h3><p>Приехал вечером, обсудили фронт работ, через два дня забрал готовую машину. Отметил скорость, качество и адекватную цену.</p></article>
                <article><h3>roma</h3><p>Красил два автомобиля локально. Сделали быстро, аккуратно и по адекватным ценам.</p></article>
                <article><h3>AKutovoi</h3><p>За 10 минут поменяли фильтры салона и двигателя. Клиент отметил низкую цену.</p></article>
                <article><h3>tcherkasov-mikhael</h3><p>Выполняют ремонт быстро и за разумную цену. Отметил хороший кузовной ремонт и хорошего механика.</p></article>
                <article><h3>Alexander T.</h3><p>Быстро и качественно переварили лонжероны.</p></article>
                <article><h3>Виталий Х.</h3><p>Сделали быстро, качественно и в срок. Клиент рекомендует сервис.</p></article>
            </div>
            <a class="btn btn-ghost dark" href="<?= YANDEX_MAPS_URL ?>" target="_blank" rel="noopener">Смотреть все отзывы на Яндекс.Картах</a>
        </div>
    </section>

    <section class="section cta-section" id="lead-form">
        <div class="container form-grid">
            <div class="form-copy">
                <p class="eyebrow">Запись в сервис</p>
                <h2 class="form-title">Опишите проблему — получите обратную связь по ремонту</h2>
                <p>Если понадобятся дополнительные работы, их нужно согласовать отдельно. Предварительная запись помогает быстрее принять автомобиль.</p>
                <img src="assets/img/metal-service.png" alt="Рабочая зона автосервиса с инструментом и индустриальным светом">
                <div class="contact-mini">
                    <a href="tel:+79185737166"><?= PHONE_PRIMARY ?></a>
                    <a href="tel:+79897048148"><?= PHONE_SECONDARY ?></a>
                </div>
            </div>
            <form class="lead-form" action="send.php" method="post" novalidate>
                <input type="hidden" name="page_url" value="">
                <input type="hidden" name="form_started_at" value="">
                <label class="hp-field">Не заполняйте это поле<input type="text" name="honeypot" tabindex="-1" autocomplete="off"></label>
                <div class="field"><label for="name">Имя</label><input id="name" name="name" type="text" autocomplete="name" required minlength="2" aria-describedby="name-error"><small id="name-error" data-error-for="name"></small></div>
                <div class="field"><label for="phone">Телефон</label><input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required aria-describedby="phone-error"><small id="phone-error" data-error-for="phone"></small></div>
                <div class="field"><label for="car">Марка и модель автомобиля</label><input id="car" name="car" type="text" maxlength="120" aria-describedby="car-error"><small id="car-error" data-error-for="car"></small></div>
                <div class="field"><label for="service">Услуга</label><select id="service" name="service" required aria-describedby="service-error"><option value="">Выберите услугу</option><?php foreach ($services as $service): ?><option value="<?= htmlspecialchars($service) ?>"><?= htmlspecialchars($service) ?></option><?php endforeach; ?></select><small id="service-error" data-error-for="service"></small></div>
                <div class="field field-wide"><label for="message">Что нужно сделать / что случилось</label><textarea id="message" name="message" rows="4" maxlength="1000" aria-describedby="message-error"></textarea><small id="message-error" data-error-for="message"></small></div>
                <div class="field"><label for="preferred_time">Удобное время связи</label><input id="preferred_time" name="preferred_time" type="text" maxlength="100" placeholder="Например, сегодня после 18:00"></div>
                <p class="policy-note">Нажимая кнопку, вы соглашаетесь на <a href="privacy.php">обработку персональных данных</a>.</p>
                <button class="btn form-submit" type="submit">Отправить заявку</button>
                <div class="form-status" role="status" aria-live="polite"></div>
            </form>
        </div>
    </section>

    <section class="section contacts" id="contacts">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">Контакты</p>
                <h2>Приезжайте в сервис, где удобно записаться и построить маршрут</h2>
                <dl class="contact-list">
                    <div><dt>Адрес</dt><dd>Объездной тупик, вл1, посёлок Государственного племенного завода Константиново</dd></div>
                    <div><dt>Телефоны</dt><dd><a href="tel:+79185737166"><?= PHONE_PRIMARY ?></a><br><a href="tel:+79897048148"><?= PHONE_SECONDARY ?></a></dd></div>
                    <div><dt>График</dt><dd>ежедневно 08:00–21:00</dd></div>
                </dl>
                <div class="hero-actions">
                    <a class="btn" href="#lead-form" data-open-form>Записаться</a>
                    <a class="btn btn-ghost dark" href="<?= YANDEX_MAPS_URL ?>" target="_blank" rel="noopener">Построить маршрут</a>
                </div>
            </div>
            <div class="map-card map-embed">
                <iframe
                    title="Яндекс.Карта: Автосервис, Объездной тупик, вл1, Константиново"
                    src="https://yandex.ru/map-widget/v1/?text=%D0%9E%D0%B1%D1%8A%D0%B5%D0%B7%D0%B4%D0%BD%D0%BE%D0%B9%20%D1%82%D1%83%D0%BF%D0%B8%D0%BA%2C%20%D0%B2%D0%BB1%2C%20%D0%BF%D0%BE%D1%81%D1%91%D0%BB%D0%BE%D0%BA%20%D0%93%D0%BE%D1%81%D1%83%D0%B4%D0%B0%D1%80%D1%81%D1%82%D0%B2%D0%B5%D0%BD%D0%BD%D0%BE%D0%B3%D0%BE%20%D0%BF%D0%BB%D0%B5%D0%BC%D0%B5%D0%BD%D0%BD%D0%BE%D0%B3%D0%BE%20%D0%B7%D0%B0%D0%B2%D0%BE%D0%B4%D0%B0%20%D0%9A%D0%BE%D0%BD%D1%81%D1%82%D0%B0%D0%BD%D1%82%D0%B8%D0%BD%D0%BE%D0%B2%D0%BE&z=15"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
                <a class="map-overlay-link" href="<?= YANDEX_MAPS_URL ?>" target="_blank" rel="noopener">Построить маршрут в Яндекс.Картах</a>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <p>© <?= $year ?> Автосервис на Объездном тупике</p>
        <a href="tel:+79185737166"><?= PHONE_PRIMARY ?></a>
        <span>Объездной тупик, вл1</span>
        <a href="<?= YANDEX_MAPS_URL ?>" target="_blank" rel="noopener">Яндекс.Карты</a>
        <a href="privacy.php">Политика обработки персональных данных</a>
        <a href="#top">Наверх</a>
    </div>
</footer>

<div class="mobile-cta" aria-label="Быстрые действия">
    <a href="tel:+79185737166">Позвонить</a>
    <a href="#lead-form" data-open-form>Записаться</a>
</div>

<script src="assets/js/app.js" defer></script>
</body>
</html>
