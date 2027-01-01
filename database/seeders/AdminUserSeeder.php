<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama_lengkap' => 'Admin Yayasan',
                'password' => hash('sha256', 'Admin@123'),
                'role' => 'admin_yayasan',
                'unit_id' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}

