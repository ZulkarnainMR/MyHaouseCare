<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            // Packages untuk Service 1: Pembersihan Rumah (Indoor)
            [
                'service_id' => 1,
                'package_name' => 'A',
                'package_title' => 'Basic',
                'price' => 80.00,
                'description' => 'Pembersihan asas untuk ruang kecil',
                'duration' => '2 jam',
                'features' => json_encode([
                    'Ruang tamu',
                    '1 bilik tidur',
                    'Vakum & mop',
                    'Basic dusting'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 1,
                'package_name' => 'B',
                'package_title' => 'Standard',
                'price' => 120.00,
                'description' => 'Pembersihan standard untuk rumah sederhana',
                'duration' => '3 jam',
                'features' => json_encode([
                    'Seluruh rumah (3 bilik)',
                    'Ruang tamu & makan',
                    'Vakum & mop semua lantai',
                    'Dusting & wiping'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 1,
                'package_name' => 'C',
                'package_title' => 'Premium',
                'price' => 180.00,
                'description' => 'Pembersihan premium dengan fokus pada dapur',
                'duration' => '4 jam',
                'features' => json_encode([
                    'Seluruh rumah',
                    'Deep clean dapur',
                    'Bilik air thoroughly',
                    'Window cleaning (inside)',
                    'Organize space'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 1,
                'package_name' => 'D',
                'package_title' => 'Deluxe',
                'price' => 250.00,
                'description' => 'Pakej lengkap termasuk upholstery',
                'duration' => '5 jam',
                'features' => json_encode([
                    'Everything in Premium',
                    'Upholstery cleaning (sofa)',
                    'Carpet deep clean',
                    'Cabinet wiping',
                    'Appliances cleaning'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Packages untuk Service 2: Pembersihan Luar (Outdoor)
            [
                'service_id' => 2,
                'package_name' => 'A',
                'package_title' => 'Basic',
                'price' => 60.00,
                'description' => 'Potong rumput sahaja',
                'duration' => '1 jam',
                'features' => json_encode([
                    'Potong rumput',
                    'Basic sweeping',
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 2,
                'package_name' => 'B',
                'package_title' => 'Standard',
                'price' => 100.00,
                'description' => 'Potong rumput & trim pokok',
                'duration' => '2 jam',
                'features' => json_encode([
                    'Potong rumput',
                    'Trim pokok & pokok renek',
                    'Kemas taman',
                    'Buang sampah'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 2,
                'package_name' => 'C',
                'package_title' => 'Premium',
                'price' => 150.00,
                'description' => 'Pembersihan luar lengkap',
                'duration' => '3 jam',
                'features' => json_encode([
                    'Everything in Standard',
                    'Cuci pathway',
                    'Clean drain',
                    'Edging',
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => 2,
                'package_name' => 'D',
                'package_title' => 'Deluxe',
                'price' => 200.00,
                'description' => 'Outdoor + pressure washing',
                'duration' => '4 jam',
                'features' => json_encode([
                    'Everything in Premium',
                    'Pressure washing driveway',
                    'Fence cleaning',
                    'Gutter cleaning'
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('packages')->insert($packages);
    }
}