<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Super Admin
        User::create([
            'name' => 'Super Admin LMS',
            'email' => 'superadmin@lms.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        // 2. Akun Admin Program (Misal untuk menghandle Program You-Rings)
        User::create([
            'name' => 'Admin Program You-Rings',
            'email' => 'adminprogram@lms.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_program',
        ]);
    }
}
