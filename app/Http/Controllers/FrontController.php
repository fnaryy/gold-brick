<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Mail\BookingConfirmation;
use App\Models\Booking;
use App\Models\City;
use App\Models\ContentBlock;
use App\Models\Event;
use App\Models\Partner;
use App\Models\TimeSlot;
use App\Services\TelegramNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Public-facing landing page and booking submission endpoint.
 */
class FrontController extends Controller
{
    /**
     * GET / — main page with hero, event list, modal and booking form.
     */
    public function index(): View
    {
        $events = Event::active()
            ->visibleOnSite()
            ->with(['images'])
            ->orderBy('order')
            ->get();

        $cities    = City::orderBy('name')->get();
        $timeSlots = TimeSlot::orderBy('time')->get();

        // Admin-managed content blocks ("плашки"), only the active ones.
        $blocks = ContentBlock::active()
            ->with('images')
            ->orderBy('order')
            ->get();

        // "Наши партнёры" — логотипы внизу главной, тоже ведутся в админке.
        $partners = Partner::active()->orderBy('order')->get();

        return view('site.index', compact('events', 'cities', 'timeSlots', 'blocks', 'partners'));
    }

    /**
     * Length (minutes) of the block a single booking holds for a given
     * service in a given city. Slots closer than this to an existing
     * booking are considered busy and hidden from the form.
     */
    public const BOOKING_BLOCK_MINUTES = 120;

    /**
     * GET /booking/slots — time slots still available for a given
     * service (event) + city + date, honouring the 2-hour block rule.
     */
    public function slots(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'city_id'  => ['required', 'integer', 'exists:cities,id'],
            'date'     => ['required', 'date_format:Y-m-d'],
        ]);

        // Minutes-since-midnight of every active booking for this service+city+date.
        $bookedMinutes = Booking::query()
            ->where('event_id', $data['event_id'])
            ->where('city_id', $data['city_id'])
            ->whereDate('date', $data['date'])
            ->where('status', '!=', Booking::STATUS_CANCELED)
            ->with('timeSlot')
            ->get()
            ->map(fn (Booking $b) => $b->timeSlot?->minutes)
            ->filter(fn ($m) => $m !== null)
            ->all();

        $available = TimeSlot::orderBy('time')->get()
            ->filter(function (TimeSlot $slot) use ($bookedMinutes) {
                foreach ($bookedMinutes as $booked) {
                    if (abs($slot->minutes - $booked) < self::BOOKING_BLOCK_MINUTES) {
                        return false; // within a 2-hour block of an existing booking
                    }
                }

                return true;
            })
            ->map(fn (TimeSlot $s) => ['id' => $s->id, 'label' => $s->display_name])
            ->values();

        return response()->json(['slots' => $available]);
    }

    /**
     * POST /book — AJAX booking submission.
     */
    public function store(BookingRequest $request, TelegramNotifier $telegram): JsonResponse
    {
        $data = $request->validated();
        $data['status'] = Booking::STATUS_PENDING;

        // Persist atomically so we never email / telegram a half-saved record.
        $booking = DB::transaction(fn () => Booking::create($data));

        // Eager-load relations once for the side-effect calls below.
        $booking->load(['event', 'timeSlot', 'city']);

        // 1) Email — sent synchronously so it goes out without needing a
        // queue worker. Failures are logged but never break the response.
        try {
            Mail::to($booking->email)->send(new BookingConfirmation($booking));
        } catch (\Throwable $e) {
            Log::error('Booking confirmation mail failed: '.$e->getMessage(), [
                'booking_id' => $booking->id,
            ]);
        }

        // 2) Telegram (safe no-op if not configured).
        $telegram->send($this->formatTelegramMessage($booking));

        return response()->json([
            'success' => true,
            'message' => 'Спасибо! Ваша заявка принята — мы свяжемся с вами в ближайшее время.',
            'booking_id' => $booking->id,
        ]);
    }

    /**
     * Build the HTML-formatted notification sent to the admin chat.
     */
    protected function formatTelegramMessage(Booking $booking): string
    {
        $esc = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

        $lines = [
            '<b>Новая заявка</b>',
            'Мероприятие: '.$esc($booking->event->title),
            'Дата: '.$booking->date->format('d.m.Y').' '.$esc($booking->timeSlot->time),
            'ФИО: '.$esc($booking->full_name),
            'Телефон: '.$esc($booking->phone),
            'Email: '.$esc($booking->email),
            'Город: '.$esc($booking->city->name),
        ];

        if (! empty($booking->school)) {
            $lines[] = 'Учебное заведение: '.$esc($booking->school);
        }

        return implode("\n", $lines);
    }
}
