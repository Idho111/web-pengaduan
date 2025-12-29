<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Super Admin',
            'nim' => null,
            'jurusan' => 'Pusat FTI',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Akun Mahasiswa
        User::create([
            'name' => 'Ridho Makwa Nugraha',
            'nim' => '230660121083',
            'jurusan' => 'Informatika',
            'role' => 'mahasiswa',
            'password' => Hash::make('123456'),
            'profile_photo' => null,
        ]);
    }
}
