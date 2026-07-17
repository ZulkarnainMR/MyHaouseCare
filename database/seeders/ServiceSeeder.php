<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'service_name' => 'Pembersihan Rumah (Indoor)',
                'description' => 'Perkhidmatan pembersihan dalaman rumah termasuk ruang tamu, bilik tidur, dapur dan bilik air',
                'category' => 'indoor',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_name' => 'Pembersihan Luar (Outdoor)',
                'description' => 'Perkhidmatan pembersihan kawasan luar rumah termasuk potong rumput, trim pokok, dan kemas taman',
                'category' => 'outdoor',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_name' => 'Cuci Tingkap & Pintu',
                'description' => 'Perkhidmatan cuci tingkap, pintu kaca, dan gril dengan professional',
                'category' => 'windows',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_name' => 'Deep Cleaning',
                'description' => 'Pembersihan menyeluruh termasuk bahagian yang jarang dibersihkan',
                'category' => 'indoor',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('services')->insert($services);
    }
}