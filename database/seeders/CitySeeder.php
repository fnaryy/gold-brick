<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = ['Челябинск', 'Екатеринбург', 'Тюмень'];

        foreach ($cities as $name) {
            City::firstOrCreate(['name' => $name]);
        }
    }
}
