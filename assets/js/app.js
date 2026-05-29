(function () {
    const nav = document.querySelector('#main-nav');
    const menuToggle = document.querySelector('.menu-toggle');
    const form = document.querySelector('.lead-form');
    const serviceSelect = document.querySelector('#service');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        nav.addEventListener('click', (event) => {
            if (event.target.matches('a')) {
                nav.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const id = link.getAttribute('href');
            if (!id || id === '#') return;
            const target = document.querySelector(id);
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    document.querySelectorAll('.accordion-trigger').forEach((button) => {
        button.addEventListener('click', () => {
            const panel = button.parentElement.querySelector('.accordion-panel');
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!expanded));
            if (panel) panel.hidden = expanded;
        });
    });

    document.querySelectorAll('[data-service]').forEach((button) => {
        button.addEventListener('click', () => {
            const value = button.getAttribute('data-service');
            if (serviceSelect && value) serviceSelect.value = value;
        });
    });

    document.querySelectorAll('[data-open-form]').forEach((button) => {
        button.addEventListener('click', () => {
            setTimeout(() => {
                const first = form ? form.querySelector('input[name="name"]') : null;
                if (first && window.innerWidth > 760) first.focus({ preventScroll: true });
            }, 450);
        });
    });

    const phoneInput = document.querySelector('#phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', () => {
            let digits = phoneInput.value.replace(/\D/g, '');
            if (digits.startsWith('8')) digits = '7' + digits.slice(1);
            if (!digits.startsWith('7')) digits = '7' + digits;
            digits = digits.slice(0, 11);

            const p1 = digits.slice(1, 4);
            const p2 = digits.slice(4, 7);
            const p3 = digits.slice(7, 9);
            const p4 = digits.slice(9, 11);
            let formatted = '+7';
            if (p1) formatted += ' (' + p1;
            if (p1.length === 3) formatted += ')';
            if (p2) formatted += ' ' + p2;
            if (p3) formatted += '-' + p3;
            if (p4) formatted += '-' + p4;
            phoneInput.value = formatted;
        });
    }

    function setError(name, message) {
        const output = document.querySelector('[data-error-for="' + name + '"]');
        const input = form ? form.querySelector('[name="' + name + '"]') : null;
        if (output) output.textContent = message || '';
        if (input) input.setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    function clearErrors() {
        if (!form) return;
        form.querySelectorAll('[data-error-for]').forEach((node) => { node.textContent = ''; });
        form.querySelectorAll('[aria-invalid]').forEach((node) => { node.removeAttribute('aria-invalid'); });
    }

    function validateClient() {
        if (!form) return false;
        clearErrors();
        let valid = true;
        const name = form.elements.name.value.trim();
        const phone = form.elements.phone.value.trim();
        const service = form.elements.service.value.trim();
        const digits = phone.replace(/\D/g, '');

        if (name.length < 2) {
            setError('name', 'Укажите имя от 2 символов');
            valid = false;
        }
        if (!(digits.length === 11 && (digits[0] === '7' || digits[0] === '8'))) {
            setError('phone', 'Укажите корректный номер телефона');
            valid = false;
        }
        if (!service) {
            setError('service', 'Выберите услугу');
            valid = false;
        }
        return valid;
    }

    if (form) {
        form.elements.page_url.value = window.location.href;
        form.elements.form_started_at.value = Math.floor(Date.now() / 1000);

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const status = form.querySelector('.form-status');
            const submit = form.querySelector('[type="submit"]');
            if (!validateClient()) return;

            status.textContent = '';
            status.className = 'form-status';
            submit.disabled = true;
            submit.textContent = 'Отправляем...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'Accept': 'application/json' },
                });
                const data = await response.json();
                clearErrors();

                if (data.success) {
                    status.textContent = data.message;
                    status.classList.add('success');
                    form.reset();
                    form.elements.page_url.value = window.location.href;
                    form.elements.form_started_at.value = Math.floor(Date.now() / 1000);
                } else {
                    status.textContent = data.message || 'Не удалось отправить заявку.';
                    status.classList.add('error');
                    if (data.errors) {
                        Object.keys(data.errors).forEach((key) => setError(key, data.errors[key]));
                    }
                }
            } catch (error) {
                status.textContent = 'Не удалось отправить заявку. Позвоните нам по телефону.';
                status.classList.add('error');
            } finally {
                submit.disabled = false;
                submit.textContent = 'Отправить заявку';
            }
        });
    }
}());
