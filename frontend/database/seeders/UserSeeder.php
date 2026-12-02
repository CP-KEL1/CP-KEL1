<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Owner
        DB::table('users')->updateOrInsert(
            ['email' => 'owner@kedaikaro.com'],
            [
                'name' => 'Owner Kedai Karo',
                'password' => Hash::make('owner123'),
                'role' => 'Owner',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Akun Kasir
        DB::table('users')->updateOrInsert(
            ['email' => 'kasir@kedaikaro.com'],
            [
                'name' => 'Kasir Kedai Karo',
                'password' => Hash::make('kasir123'),
                'role' => 'Kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
