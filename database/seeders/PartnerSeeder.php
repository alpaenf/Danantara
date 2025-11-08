<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'PT Pertamina (Persero)',
                'slug' => 'pertamina',
                'type' => 'soe',
                'description' => 'BUMN di bidang energi',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'PT PLN (Persero)',
                'slug' => 'pln',
                'type' => 'soe',
                'description' => 'BUMN di bidang kelistrikan',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Kementerian PUPR',
                'slug' => 'kementerian-pupr',
                'type' => 'government',
                'description' => 'Kementerian Pekerjaan Umum dan Perumahan Rakyat',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'name' => 'PT Waskita Karya (Persero)',
                'slug' => 'waskita-karya',
                'type' => 'soe',
                'description' => 'BUMN konstruksi',
                'is_active' => true,
                'display_order' => 4,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::create($partner);
        }
    }
}
