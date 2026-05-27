<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            ['time' => '10:00', 'label' => 'Утренний'],
            ['time' => '12:00', 'label' => 'Дневной'],
            ['time' => '14:00', 'label' => 'Послеобеденный'],
            ['time' => '16:00', 'label' => 'Вечерний'],
        ];

        foreach ($slots as $slot) {
            TimeSlot::firstOrCreate(['time' => $slot['time']], $slot);
        }
    }
}
