<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
          // Membuat user admin tunggal
            User::create([
            'name' => 'Admin Masjid',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(), // Otomatis verifikasi email
            'password' => Hash::make('123'), // Password default adalah "password"
        ]);
    }
}