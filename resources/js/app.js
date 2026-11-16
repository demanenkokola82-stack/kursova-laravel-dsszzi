/**
 * Клієнтські сценарії WEB-застосунку.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Мобільне меню навігації.
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            menu.classList.toggle('flex', open);
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    // 2. Підтвердження небезпечних дій (видалення, скасування заявки).
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // 3. Автоматичне приховування flash-повідомлень.
    document.querySelectorAll('[data-flash]').forEach((el) => {
        const close = () => {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        };
        el.querySelector('[data-flash-close]')?.addEventListener('click', close);
        setTimeout(close, 6000);
    });

    // 4. Попередній перегляд та клієнтська перевірка зображення перед завантаженням.
    const fileInput = document.querySelector('[data-image-input]');
    const preview = document.querySelector('[data-image-preview]');
    const hint = document.querySelector('[data-image-hint]');
    if (fileInput && preview) {
        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (!file) return;
            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type) || file.size > 2 * 1024 * 1024) {
                hint.textContent = 'Увага: дозволено JPEG, PNG або WebP розміром до 2 МБ.';
                hint.classList.add('text-red-600');
            } else {
                hint.textContent = `${file.name} (${(file.size / 1024).toFixed(0)} КБ)`;
                hint.classList.remove('text-red-600');
            }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    }

    // 5. Лічильник символів для текстових полів.
    document.querySelectorAll('[data-counter]').forEach((field) => {
        const out = document.querySelector(field.dataset.counter);
        const max = field.getAttribute('maxlength');
        const update = () => { out.textContent = `${field.value.length} / ${max}`; };
        field.addEventListener('input', update);
        update();
    });

    // 6. Автоматичне подання форми фільтрів при зміні категорії.
    document.querySelectorAll('[data-autosubmit]').forEach((el) => {
        el.addEventListener('change', () => el.form.submit());
    });
});
