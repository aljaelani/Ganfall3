<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Admin untuk login ke Filament
        User::create([
            'name' => 'Bambang Priambodo',
            'email' => 'admin@ganfall.test',
            'password' => Hash::make('password123'), // ganti password sesuai keinginanmu
            'role' => 'admin',
        ]);

        // Contoh membuat akun Customer biasa
        User::create([
            'name' => 'Al Ghifari',
            'email' => 'al@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }
}
