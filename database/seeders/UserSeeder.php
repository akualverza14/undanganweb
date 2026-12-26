<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Utama
        User::updateOrCreate(
            ['email' => 'admin@chara.id'],
            [
                'name' => 'Admin CHARA',
                'no_whatsapp' => '6281234567890',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'kuota' => 999,
                'status' => true,
            ]
        );

        // Akun Customer Contoh (Kuota 1 untuk testing buat undangan)
        User::updateOrCreate(
            ['email' => 'customer@chara.id'],
            [
                'name' => 'Arka Pratama',
                'no_whatsapp' => '6289876543210',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'kuota' => 1,
                'status' => true,
            ]
        );
    }
}