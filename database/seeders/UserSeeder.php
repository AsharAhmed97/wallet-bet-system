<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //creating two sample users
        User::updateOrCreate(
            ['email' => 'user1@example.com'],
            ['name' => 'User One', 'password' => bcrypt('password')]
        );

        User::updateOrCreate(
            ['email' => 'user2@example.com'],
            ['name' => 'User Two', 'password' => bcrypt('password')]
        );

    }
}
