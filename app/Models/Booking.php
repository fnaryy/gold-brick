<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Booking — submitted via the public booking form.
 *
 * Statuses:
 *   pending   — just submitted, admin has not reviewed it yet
 *   processed — admin confirmed the booking
 *   canceled  — admin or user cancelled it
 *
 * @property int                 $id
 * @property int                 $event_id
 * @property \Carbon\Carbon      $date
 * @property int                 $time_slot_id
 * @property string              $full_name
 * @property string              $email
 * @property string              $phone
 * @property string|null         $school
 * @property int                 $city_id
 * @property string              $status
 * @property bool                $reminder_sent_1day
 * @property bool                $reminder_sent_3day
 * @property \Carbon\Carbon      $created_at
 * @property \Carbon\Carbon      $updated_at
 * @property-read Event          $event
 * @property-read TimeSlot       $timeSlot
 * @property-read City           $city
 */
class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_PROCESSED = 'processed';
    public const STATUS_CANCELED  = 'canceled';

    public const STATUSES = [
        self::STATUS_PENDING   => 'Новая',
        self::STATUS_PROCESSED => 'Обработана',
        self::STATUS_CANCELED  => 'Отменена',
    ];

    protected $fillable = [
        'event_id',
        'date',
        'time_slot_id',
        'full_name',
        'email',
        'phone',
        'school',
        'city_id',
        'status',
        'reminder_sent_1day',
        'reminder_sent_3day',
    ];

    protected $casts = [
        'date'               => 'date',
        'reminder_sent_1day' => 'boolean',
        'reminder_sent_3day' => 'boolean',
    ];

    // -----------------------------------------------------------------
    // Relations
    // -----------------------------------------------------------------

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
