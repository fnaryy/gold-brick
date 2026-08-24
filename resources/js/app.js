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
            // Re-fetch available time slots whenever the date changes.
            onChange: () => refreshTimeSlots(),
        });
    }

    /* ------------------------------------------------------------------
     *  Phone — Russian mask "+7 (XXX) XXX-XX-XX". The number must be
     *  entered in full (11 digits) before the form can be submitted.
     * -----------------------------------------------------------------*/
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        const formatPhone = (raw) => {
            let digits = raw.replace(/\D/g, '');
            if (!digits) return '';
            if (digits[0] === '8') digits = '7' + digits.slice(1); // 8… → 7…
            if (digits[0] !== '7') digits = '7' + digits;          // assume RU country code
            digits = digits.slice(0, 11);                          // 7 + 10 national digits

            const d = digits.slice(1); // national part (up to 10 digits)
            let out = '+7';
            if (d.length > 0)  out += ' (' + d.slice(0, 3);
            if (d.length >= 3) out += ')';
            if (d.length > 3)  out += ' ' + d.slice(3, 6);
            if (d.length > 6)  out += '-' + d.slice(6, 8);
            if (d.length > 8)  out += '-' + d.slice(8, 10);
            return out;
        };

        const validatePhone = () => {
            const digits = phoneInput.value.replace(/\D/g, '');
            phoneInput.setCustomValidity(
                digits.length === 11 ? '' : 'Введите номер телефона полностью: +7 (XXX) XXX-XX-XX'
            );
        };

        phoneInput.addEventListener('input', () => {
            phoneInput.value = formatPhone(phoneInput.value);
            validatePhone();
        });
        phoneInput.addEventListener('focus', () => {
            if (!phoneInput.value) phoneInput.value = '+7 (';
            validatePhone();
        });
        phoneInput.addEventListener('blur', () => {
            // Drop the helper prefix if the user typed nothing meaningful.
            if (phoneInput.value.replace(/\D/g, '') === '7') phoneInput.value = '';
            validatePhone();
        });
        validatePhone();
    }

    /* ------------------------------------------------------------------
     *  Available time slots — a booking holds a 2-hour block for the same
     *  service in the same city, so slots within 2h of an existing booking
     *  are hidden. We refresh the dropdown whenever service / city / date
     *  changes. (Hoisted function declaration so flatpickr.onChange above
     *  can reference it.)
     * -----------------------------------------------------------------*/
    async function refreshTimeSlots() {
        const eventSel = document.getElementById('event_id');
        const citySel  = document.getElementById('city_id');
        const timeSel  = document.getElementById('time_slot_id');
        const dateEl   = document.getElementById('date');
        if (!eventSel || !citySel || !timeSel || !dateEl) return;

        // Need all three to compute availability; otherwise leave as-is.
        if (!eventSel.value || !citySel.value || !dateEl.value) return;

        const params = new URLSearchParams({
            event_id: eventSel.value,
            city_id:  citySel.value,
            date:     dateEl.value,
        });

        try {
            const res = await fetch(`/booking/slots?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();

            const previous = timeSel.value;
            timeSel.innerHTML = '<option value="">— выберите —</option>';
            let keptPrevious = false;
            (data.slots || []).forEach((slot) => {
                const opt = document.createElement('option');
                opt.value = String(slot.id);
                opt.textContent = slot.label;
                if (String(slot.id) === previous) {
                    opt.selected = true;
                    keptPrevious = true;
                }
                timeSel.appendChild(opt);
            });
            if (!keptPrevious) timeSel.value = '';
        } catch (_e) {
            // Network hiccup — keep whatever options are already shown.
        }
    }

    document.getElementById('event_id')?.addEventListener('change', refreshTimeSlots);
    document.getElementById('city_id')?.addEventListener('change', refreshTimeSlots);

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
            } else if (response.status === 419) {
                window.showToast('Сессия страницы устарела. Обновите страницу и попробуйте ещё раз.', 'error');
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
