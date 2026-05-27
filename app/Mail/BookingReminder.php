<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * "Don't forget about your event!" reminder.
 *
 * The same Mailable is reused for both 1-day and 3-day reminders;
 * the constructor receives the offset to render the right copy.
 */
class BookingReminder extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    /**
     * @param int $daysBefore  1 or 3 — used to vary the subject line and copy.
     */
    public function __construct(public Booking $booking, public int $daysBefore)
    {
    }

    public function envelope(): Envelope
    {
        $subject = $this->daysBefore === 1
            ? 'COLD Bricks — мероприятие уже завтра!'
            : 'COLD Bricks — напоминание о мероприятии';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking.reminder',
            with: [
                'booking'    => $this->booking,
                'daysBefore' => $this->daysBefore,
            ],
        );
    }
}
