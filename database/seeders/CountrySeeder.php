<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'name' => 'United States',
                'iso_code' => 'US',
                'flag_emoji' => '🇺🇸',
                'timezone' => 'America/New_York',
                'peak_start_hour' => 9,
                'peak_end_hour' => 18,
            ],
            [
                'name' => 'United Kingdom',
                'iso_code' => 'GB',
                'flag_emoji' => '🇬🇧',
                'timezone' => 'Europe/London',
                'peak_start_hour' => 9,
                'peak_end_hour' => 17,
            ],
            [
                'name' => 'France',
                'iso_code' => 'FR',
                'flag_emoji' => '🇫🇷',
                'timezone' => 'Europe/Paris',
                'peak_start_hour' => 9,
                'peak_end_hour' => 18,
            ],
            [
                'name' => 'Germany',
                'iso_code' => 'DE',
                'flag_emoji' => '🇩🇪',
                'timezone' => 'Europe/Berlin',
                'peak_start_hour' => 8,
                'peak_end_hour' => 17,
            ],
            [
                'name' => 'Japan',
                'iso_code' => 'JP',
                'flag_emoji' => '🇯🇵',
                'timezone' => 'Asia/Tokyo',
                'peak_start_hour' => 9,
                'peak_end_hour' => 18,
            ],
            [
                'name' => 'Australia',
                'iso_code' => 'AU',
                'flag_emoji' => '🇦🇺',
                'timezone' => 'Australia/Sydney',
                'peak_start_hour' => 9,
                'peak_end_hour' => 17,
            ],
        ];

        foreach ($countries as $data) {
            Country::updateOrCreate(['iso_code' => $data['iso_code']], $data);
        }
    }
}
