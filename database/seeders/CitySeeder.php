<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALBAR')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '61.01', 'name' => 'Kabupaten Sambas']);
        City::create(['province_id' => $province->id, 'code' => '61.04', 'name' => 'Kabupaten Ketapang']);
        City::create(['province_id' => $province->id, 'code' => '61.71', 'name' => 'Kota Pontianak']);
        City::create(['province_id' => $province->id, 'code' => '61.72', 'name' => 'Kota Singkawang']);
    }
}