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
        // 1. Akun Khusus Admin Toko Kue Sweet Delights
        User::updateOrCreate(
            ['email' => 'admin@sweetdelights.com'],
            [
                'name' => 'Admin Sweet Delights',
                'password' => Hash::make('admin12345'),
            ]
        );

        // 2. Akun Dummy Tambahan (Opsional untuk pengujian)
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );
    }
}