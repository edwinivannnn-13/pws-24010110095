<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '61.01' => ['61.01.01' => 'Sambas', '61.01.02' => 'Teluk Keramat'],
            '61.04' => ['61.04.01' => 'Matan Hilir Utara', '61.04.02' => 'Marau'],
            '61.71' => ['61.71.01' => 'Pontianak Selatan', '61.71.02' => 'Pontianak Timur'],
            '61.72' => ['61.72.01' => 'Singkawang Tengah', '61.72.02' => 'Singkawang Barat'],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $code => $name) {
                District::create(['city_id' => $city->id, 'code' => $code, 'name' => $name]);
            }
        }
    }
}