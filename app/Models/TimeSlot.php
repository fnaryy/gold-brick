<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Global booking time slot (e.g. 10:00, 12:00).
 */
class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = ['time', 'label'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Display string used in selects and emails: "10:00 — Утро".
     */
    protected function displayName(): Attribute
    {
        return Attribute::get(function (): string {
            return $this->label
                ? "{$this->time} — {$this->label}"
                : $this->time;
        });
    }

    /**
     * Slot time expressed in minutes since midnight (e.g. "10:30" => 630).
     * Used to compute the 2-hour booking block between slots.
     */
    protected function minutes(): Attribute
    {
        return Attribute::get(function (): int {
            [$h, $m] = array_map('intval', explode(':', $this->time));

            return $h * 60 + $m;
        });
    }
}
