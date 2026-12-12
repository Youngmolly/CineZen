<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CineZen',
            'username' => 'admin',
            'email' => 'admin@cinezen.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'User CineZen',
            'username' => 'user',
            'email' => 'user@cinezen.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '089876543210',
        ]);
    }
}