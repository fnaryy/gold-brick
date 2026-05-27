<?php

namespace App\Http\Requests;

use App\Models\Event;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validates a booking submission coming from the public form.
 *
 * Custom rules:
 *   - the event must be active
 *   - the time slot must exist
 *   - the chosen date must not be in the past
 */
class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Public endpoint — no auth required.
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id'     => ['required', 'integer', 'exists:events,id'],
            'date'         => ['required', 'date', 'date_format:Y-m-d'],
            'time_slot_id' => ['required', 'integer', 'exists:time_slots,id'],
            'full_name'    => ['required', 'string', 'min:2', 'max:120'],
            'email'        => ['required', 'email:rfc', 'max:160'],
            'phone'        => ['required', 'string', 'min:5', 'max:32'],
            'school'       => ['required', 'string', 'min:2', 'max:160'],
            'city_id'      => ['required', 'integer', 'exists:cities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required'     => 'Выберите мероприятие.',
            'event_id.exists'       => 'Выбранное мероприятие недоступно.',
            'date.required'         => 'Укажите дату.',
            'date.date_format'      => 'Дата должна быть в формате ГГГГ-ММ-ДД.',
            'time_slot_id.required' => 'Выберите время.',
            'time_slot_id.exists'   => 'Выбранное время недоступно.',
            'full_name.required'    => 'Укажите ФИО.',
            'email.required'        => 'Укажите email.',
            'email.email'           => 'Некорректный email.',
            'phone.required'        => 'Укажите телефон.',
            'school.required'       => 'Укажите учебное заведение.',
            'school.min'            => 'Слишком короткое название учебного заведения.',
            'city_id.required'      => 'Выберите город.',
            'city_id.exists'        => 'Выбранный город недоступен.',
        ];
    }

    /**
     * Domain rules that can't be expressed as a simple validator rule.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            // 1) Event must be active.
            if ($eventId = $this->input('event_id')) {
                $event = Event::find($eventId);
                if ($event && ! $event->is_active) {
                    $v->errors()->add('event_id', 'Мероприятие сейчас неактивно.');
                }
            }

            // 2) Date must not be in the past (we still allow today).
            if ($date = $this->input('date')) {
                try {
                    $parsed = Carbon::parse($date)->startOfDay();
                    if ($parsed->lt(Carbon::today())) {
                        $v->errors()->add('date', 'Дата не может быть в прошлом.');
                    }
                } catch (\Throwable) {
                    $v->errors()->add('date', 'Некорректная дата.');
                }
            }

            // 3) Time slot must really exist (exists rule already covers it,
            // but we double-check here so a deleted slot doesn't pass).
            if ($slotId = $this->input('time_slot_id')) {
                if (! TimeSlot::whereKey($slotId)->exists()) {
                    $v->errors()->add('time_slot_id', 'Время больше недоступно.');
                }
            }
        });
    }
}
