<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\ISP;
use Illuminate\Database\Seeder;

class ISPSeeder extends Seeder
{
    public function run(): void
    {
        $us = Country::where('iso_code', 'US')->first();
        $gb = Country::where('iso_code', 'GB')->first();
        $fr = Country::where('iso_code', 'FR')->first();
        $de = Country::where('iso_code', 'DE')->first();
        $jp = Country::where('iso_code', 'JP')->first();
        $au = Country::where('iso_code', 'AU')->first();

        $isps = [
            // US ISPs
            [
                'country_id' => $us->id,
                'name' => 'Gmail (Google Mail)',
                'description' => 'Global webmail provider with strict tab filtering, TLS enforcement, and postmaster tools feedback loop.',
                'website' => 'https://gmail.com',
                'is_active' => true,
            ],
            [
                'country_id' => $us->id,
                'name' => 'Outlook / Hotmail',
                'description' => 'Microsoft webmail service requiring strict SPF, DKIM, and DMARC alignment via SNDS monitoring.',
                'website' => 'https://outlook.live.com',
                'is_active' => true,
            ],
            [
                'country_id' => $us->id,
                'name' => 'Yahoo Mail',
                'description' => 'Major consumer ISP with strict 2024 Sender Guidelines requiring one-click unsubscribes and low spam rates.',
                'website' => 'https://mail.yahoo.com',
                'is_active' => true,
            ],
            [
                'country_id' => $us->id,
                'name' => 'Comcast / Xfinity',
                'description' => 'US cable provider ISP with aggressive IP rate-limiting and connection-based blacklisting.',
                'website' => 'https://xfinity.com',
                'is_active' => true,
            ],

            // UK ISPs
            [
                'country_id' => $gb->id,
                'name' => 'BT Internet',
                'description' => 'Leading UK telecom provider. Monitors sender reputation using Cloudmark filters.',
                'website' => 'https://bt.com',
                'is_active' => true,
            ],
            [
                'country_id' => $gb->id,
                'name' => 'Virgin Media',
                'description' => 'UK broadband provider operating high-volume spam filtering rules.',
                'website' => 'https://virginmedia.com',
                'is_active' => true,
            ],

            // FR ISPs
            [
                'country_id' => $fr->id,
                'name' => 'Orange FR',
                'description' => 'Primary French ISP. High sensitivity to Return-Path domain consistency and bounce rates.',
                'website' => 'https://orange.fr',
                'is_active' => true,
            ],
            [
                'country_id' => $fr->id,
                'name' => 'SFR / Numericable',
                'description' => 'Major French mobile and internet service provider.',
                'website' => 'https://sfr.fr',
                'is_active' => true,
            ],

            // DE ISPs
            [
                'country_id' => $de->id,
                'name' => 'GMX.de',
                'description' => '1&1 Mail & Media ISP. Requires strict CSA certification standards and DKIM signing.',
                'website' => 'https://gmx.de',
                'is_active' => true,
            ],
            [
                'country_id' => $de->id,
                'name' => 'Web.de',
                'description' => 'Popular German free webmail service sharing filtering engine with GMX.',
                'website' => 'https://web.de',
                'is_active' => true,
            ],

            // JP ISPs
            [
                'country_id' => $jp->id,
                'name' => 'Yahoo Japan',
                'description' => 'Independent Japanese portal ISP with high UTF-8 character encoding standards.',
                'website' => 'https://yahoo.co.jp',
                'is_active' => true,
            ],

            // AU ISPs
            [
                'country_id' => $au->id,
                'name' => 'Telstra / BigPond',
                'description' => 'Largest Australian ISP requiring clean IP warmup history.',
                'website' => 'https://telstra.com.au',
                'is_active' => true,
            ],
        ];

        foreach ($isps as $data) {
            ISP::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}
