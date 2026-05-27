<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * "Your booking has been received" email — sent synchronously.
 *
 * We intentionally do NOT implement ShouldQueue: the booking form is a
 * direct user action and we want the confirmation in the inbox immediately,
 * without requiring a queue worker to be running.
 */
class BookingConfirmation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'COLD Bricks — заявка получена',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking.confirmation',
            with: [
                'booking' => $this->booking,
            ],
        );
    }
}
