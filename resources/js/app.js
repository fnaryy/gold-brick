import './bootstrap';

import Alpine from 'alpinejs';
import flatpickr from 'flatpickr';
import { Russian } from 'flatpickr/dist/l10n/ru.js';

window.Alpine = Alpine;
Alpine.start();

/* ----------------------------------------------------------------------
 *  Toast helper — surfaced as window.showToast() so Blade can call it.
 * --------------------------------------------------------------------*/
const toastContainer = () => document.getElementById('cb-toast');

window.showToast = function (message, type = 'success') {
    const host = toastContainer();
    if (!host) return;

    const el = document.createElement('div');
    el.className = [
        'pointer-events-auto',
        'min-w-[260px] max-w-sm',
        'px-4 py-3 rounded-xl shadow-lg text-sm font-medium',
        'transition transform translate-x-6 opacity-0',
        type === 'success' ? 'bg-emerald-600 text-white' :
        type === 'error'   ? 'bg-rose-600 text-white'    :
                             'bg-slate-900 text-white',
    ].join(' ');
    el.textContent = message;
    host.appendChild(el);

    requestAnimationFrame(() => {
        el.classList.remove('translate-x-6', 'opacity-0');
    });

    setTimeout(() => {
        el.classList.add('opacity-0', 'translate-x-6');
        setTimeout(() => el.remove(), 300);
    }, 4500);
};

/* ----------------------------------------------------------------------
 *  Flatpickr — Russian locale, no past days.
 * --------------------------------------------------------------------*/
document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('date');
    if (dateInput) {
        flatpickr(dateInput, {
            locale: Russian,
            minDate: 'today',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd.m.Y',
            disableMobile: true,
            static: false,
            // Custom class for the calendar wrapper so we can theme it.
            onReady: (_dates, _str, fp) => {
                fp.calendarContainer?.classList.add('cb-theme');
            },
        });
    }

    /* ------------------------------------------------------------------
     *  Booking form — AJAX submission with validation feedback.
     * -----------------------------------------------------------------*/
    const form = document.getElementById('booking-form');
    if (!form) return;

    const submitButton = form.querySelector('#booking-submit');
    const submitLabel  = submitButton?.querySelector('.submit-label');
    const submitSpin   = submitButton?.querySelector('.submit-spinner');
    const errorBox     = document.getElementById('booking-errors');

    const setBusy = (busy) => {
        if (!submitButton) return;
        submitButton.disabled = busy;
        submitLabel?.classList.toggle('opacity-0', busy);
        submitSpin?.classList.toggle('hidden', !busy);
    };

    const renderErrors = (errors) => {
        if (!errorBox) return;
        if (!errors || Object.keys(errors).length === 0) {
            errorBox.classList.add('hidden');
            errorBox.innerHTML = '';
            return;
        }
        errorBox.innerHTML = Object.values(errors)
            .flat()
            .map((msg) => `<div>• ${msg}</div>`)
            .join('');
        errorBox.classList.remove('hidden');
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        renderErrors(null);
        setBusy(true);

        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        // The form's HTML `action` attribute is the source of truth — it
        // points at /book even when JS is disabled, so non-JS POST still works.
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept':       'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                },
                body: formData,
            });

            const payload = await response.json().catch(() => ({}));

            if (response.ok && payload.success) {
                window.showToast(payload.message || 'Заявка принята!', 'success');
                form.reset();
                if (dateInput?._flatpickr) {
                    dateInput._flatpickr.clear();
                }
            } else if (response.status === 422) {
                renderErrors(payload.errors || {});
                window.showToast('Проверьте поля формы', 'error');
            } else {
                window.showToast(payload.message || 'Не удалось отправить заявку. Попробуйте позже.', 'error');
            }
        } catch (err) {
            window.showToast('Ошибка сети. Попробуйте ещё раз.', 'error');
        } finally {
            setBusy(false);
        }
    });
});
