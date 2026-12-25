<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Mahasiswa',
            'email' => 'user@example.com',
            'password' => 'user123',
            'role' => 'user',
        ]);

        User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator@example.com',
            'password' => 'operator123',
            'role' => 'operator',
        ]);
    }
}