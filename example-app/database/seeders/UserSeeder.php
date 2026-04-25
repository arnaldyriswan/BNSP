<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Admin
        \App\Models\User::create([
            'name'         => 'Administrator',
            'email'        => 'admin@toko.com',
            'password'     => bcrypt('admin123'),
            'role'         => 'admin',
        ]);

        // User Biasa
        \App\Models\User::create([
            'name'         => 'User',
            'email'        => 'user@toko.com',
            'password'     => bcrypt('user123'),
            'role'         => 'user',
        ]);

        // User Biasa 2
        \App\Models\User::create([
            'name'         => 'Siti Nurhayati',
            'email'        => 'siti@toko.com',
            'password'     => bcrypt('password123'),
            'role'         => 'user',
        ]);
    }
}
