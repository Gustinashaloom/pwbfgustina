<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrator',
            'nickname' => 'Admin',
            'email' => 'admin@example.com',
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Regular User',
            'nickname' => 'User',
            'email' => 'user@example.com',
            'phone' => '089876543210',
            'role' => 'user',
        ]);
    }
}
