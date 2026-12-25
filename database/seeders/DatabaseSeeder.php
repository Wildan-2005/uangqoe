<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin awal (ganti password ini setelah live di produksi)
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => null,
                'password' => 'Admin12345!',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Akun demo pengguna biasa untuk pengujian cepat
        $demoUser = User::firstOrCreate(
            ['username' => 'userdemo'],
            [
                'name' => 'Pengguna Demo',
                'email' => null,
                'password' => 'Demo12345!',
                'role' => 'pengguna',
                'is_active' => true,
            ]
        );

        Category::seedDefaultsForUser($demoUser);
    }
}