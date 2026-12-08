<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rs@gmail.com'],
            [
                'name' => 'Dr. Andi (Rumah Sakit)',
                'password' => Hash::make('password123'),
                'role' => 'rumah_sakit',
            ]
        );

        User::updateOrCreate(
            ['email' => 'rm@gmail.com'],
            [
                'name' => 'Budi (Rumah Makan)',
                'password' => Hash::make('password123'),
                'role' => 'rumah_makan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'toko@gmail.com'],
            [
                'name' => 'Siti (Toko)',
                'password' => Hash::make('password123'),
                'role' => 'toko',
            ]
        );
    }
}