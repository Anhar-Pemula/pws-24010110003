<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $kampar = City::where('code', '14.01')->firstOrFail();
        District::create(['city_id' => $kampar->id, 'code' => '14.01.01', 'name' => 'Bangkinang Kota']);
        District::create(['city_id' => $kampar->id, 'code' => '14.01.02', 'name' => 'Kampar']);

        $bengkalis = City::where('code', '14.03')->firstOrFail();
        District::create(['city_id' => $bengkalis->id, 'code' => '14.03.01', 'name' => 'Bengkalis']);
        District::create(['city_id' => $bengkalis->id, 'code' => '14.03.09', 'name' => 'Mandau']);

        $siak = City::where('code', '14.08')->firstOrFail();
        District::create(['city_id' => $siak->id, 'code' => '14.08.01', 'name' => 'Siak']);
        District::create(['city_id' => $siak->id, 'code' => '14.08.04', 'name' => 'Tualang']);

        $pekanbaru = City::where('code', '14.71')->firstOrFail();
        District::create(['city_id' => $pekanbaru->id, 'code' => '14.71.02', 'name' => 'Pekanbaru Kota']);
        District::create(['city_id' => $pekanbaru->id, 'code' => '14.71.03', 'name' => 'Sail']);
    }
}