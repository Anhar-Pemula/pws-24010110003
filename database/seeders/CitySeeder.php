<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $province = Province::where('code', 'RIAU')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '14.01', 'name' => 'Kabupaten Kampar']);
        City::create(['province_id' => $province->id, 'code' => '14.03', 'name' => 'Kabupaten Bengkalis']);
        City::create(['province_id' => $province->id, 'code' => '14.08', 'name' => 'Kabupaten Siak']);
        City::create(['province_id' => $province->id, 'code' => '14.71', 'name' => 'Kota Pekanbaru']);
    }
}