<?php

namespace App\Console\Commands;

use App\Mail\BookingReminder;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Sends reminders to users about an upcoming booking.
 *
 * Triggered every hour by the scheduler (see App\Console\Kernel).
 * Each booking gets at most one 3-day reminder and one 1-day reminder.
 */
class SendBookingReminders extends Command
{
    protected $signature   = 'bookings:send-reminders';
    protected $description = 'Send 1-day and 3-day reminders for upcoming bookings';

    public function handle(): int
    {
        $today = Carbon::today();

        $this->sendForOffset(1, $today->copy()->addDay());
        $this->sendForOffset(3, $today->copy()->addDays(3));

        $this->info('Reminders dispatch finished.');

        return self::SUCCESS;
    }

    /**
     * @param int    $daysBefore  1 or 3
     * @param Carbon $targetDate  Calendar date of the event being reminded about
     */
    protected function sendForOffset(int $daysBefore, Carbon $targetDate): void
    {
        $flag = "reminder_sent_{$daysBefore}day";

        $bookings = Booking::query()
            ->with(['event', 'timeSlot', 'city'])
            ->whereDate('date', $targetDate->toDateString())
            ->where('status', '!=', Booking::STATUS_CANCELED)
            ->where($flag, false)
            ->get();

        if ($bookings->isEmpty()) {
            $this->line("[{$daysBefore}d] no bookings to remind for {$targetDate->toDateString()}");

            return;
        }

        foreach ($bookings as $booking) {
            try {
                Mail::to($booking->email)->queue(new BookingReminder($booking, $daysBefore));
                $booking->forceFill([$flag => true])->save();
                $this->line("[{$daysBefore}d] queued reminder for booking #{$booking->id}");
            } catch (\Throwable $e) {
                Log::error('Reminder mail failed', [
                    'booking_id'  => $booking->id,
                    'days_before' => $daysBefore,
                    'exception'   => $e->getMessage(),
                ]);
            }
        }
    }
}
