<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        // Booking time slots shown in the form (stored zero-padded so the
        // string sort matches chronological order).
        $times = [
            '09:00',
            '09:30',
            '10:00',
            '10:30',
            '11:00',
            '11:30',
            '12:00',
            '12:20',
            '13:30',
        ];

        // Re-map existing rows in place first (keeps booking foreign keys valid,
        // `time` is unique with restrictOnDelete), then create any missing slots.
        $existing = TimeSlot::orderBy('id')->get();

        foreach ($times as $i => $time) {
            if (isset($existing[$i])) {
                $existing[$i]->update(['time' => $time, 'label' => null]);
            } else {
                TimeSlot::create(['time' => $time, 'label' => null]);
            }
        }

        // Drop leftover slots outside the new list, but only if unused by bookings.
        TimeSlot::whereNotIn('time', $times)
            ->whereDoesntHave('bookings')
            ->delete();
    }
}
