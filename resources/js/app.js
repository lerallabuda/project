const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// --- тема ---
document.getElementById('theme-toggle')?.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'zenco' ? 'zenco-dark' : 'zenco';
    document.documentElement.dataset.theme = next;
    try {
        localStorage.setItem('theme', next);
    } catch (e) {}
});

// --- подтверждение опасных действий: <form data-confirm="..."> ---
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// --- модальные окна: <button data-modal-open="id"> открывает <dialog id="id"> ---
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-modal-open]');
    if (trigger) {
        document.getElementById(trigger.dataset.modalOpen)?.showModal();
    }
});

// --- карусель ---
document.querySelectorAll('[data-carousel]').forEach((root) => {
    const track = root.querySelector('[data-carousel-track]');
    if (!track) return;

    const scroll = (direction) =>
        track.scrollBy({
            left: direction * Math.max(track.clientWidth * 0.8, 240),
            behavior: reduceMotion ? 'auto' : 'smooth',
        });

    root.querySelector('[data-carousel-prev]')?.addEventListener('click', () => scroll(-1));
    root.querySelector('[data-carousel-next]')?.addEventListener('click', () => scroll(1));
});

// --- появление блоков при прокрутке ---
const revealItems = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );
    revealItems.forEach((el) => observer.observe(el));
} else {
    revealItems.forEach((el) => el.classList.add('is-visible'));
}

// --- клиентская валидация форм <form data-validate> (сервер всё равно проверяет заново) ---
const messages = document.body.dataset;

function errorText(field) {
    const v = field.validity;
    if (v.valueMissing) return messages.msgRequired;
    if (v.typeMismatch && field.type === 'email') return messages.msgEmail;
    if (v.tooShort) return (messages.msgMinlength || '').replace('{min}', field.minLength);
    return messages.msgInvalid || field.validationMessage;
}

function clearError(field) {
    field.removeAttribute('aria-invalid');
    field.classList.remove('input-error', 'textarea-error');
    field.closest('.fieldset')?.querySelector('[data-js-error]')?.remove();
}

function showError(field) {
    clearError(field);
    field.setAttribute('aria-invalid', 'true');
    field.classList.add(field.tagName === 'TEXTAREA' ? 'textarea-error' : 'input-error');

    const note = document.createElement('p');
    note.className = 'text-error text-sm';
    note.setAttribute('role', 'alert');
    note.dataset.jsError = '';
    note.textContent = errorText(field);
    field.insertAdjacentElement('afterend', note);
}

document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.noValidate = true; // без JS остаётся обычная проверка браузера

    form.addEventListener('submit', (event) => {
        const invalid = [...form.elements].filter((el) => el.willValidate && !el.checkValidity());
        form.querySelectorAll('[data-js-error]').forEach((el) => el.remove());

        if (invalid.length) {
            event.preventDefault();
            invalid.forEach(showError);
            invalid[0].focus();
        }
    });

    form.addEventListener('input', (event) => {
        if (event.target.matches('input, textarea')) clearError(event.target);
    });
});

// --- PWA: service worker только в собранной версии ---
if ('serviceWorker' in navigator && import.meta.env.PROD) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}