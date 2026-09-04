<?php

namespace Database\Seeders;

use App\Models\Regency;
use Illuminate\Database\Seeder;

class RegencySeeder extends Seeder
{
    public function run(): void
    {
        $regencies = [
            [
                'name' => 'Kota Surabaya',
                'latitude' => -7.2575,
                'longitude' => 112.7521,
                'total_subdistrict' => 31,
                'total_sar_officer' => 10,
            ],
        ];

        foreach ($regencies as $regency) {
            Regency::create($regency);
        }
    }
}