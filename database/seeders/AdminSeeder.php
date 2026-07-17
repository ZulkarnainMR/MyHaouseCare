<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Insert admin user
        DB::table('pengguna')->insert([
            'fullname' => 'Admin MyHouseCare',
            'email' => 'admin@myhousecare.com',
            'password' => Hash::make('admin123'),
            'userlevel' => 'admin',
            'no_tel' => '0123456789',
            'alamat' => 'MyHouseCare HQ, Melaka',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert sample user
        DB::table('pengguna')->insert([
            'fullname' => 'Muhammad Ali',
            'email' => 'ali@gmail.com',
            'password' => Hash::make('123456'),
            'userlevel' => 'user',
            'no_tel' => '0198765432',
            'alamat' => 'Taman Melaka Raya, Melaka',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}