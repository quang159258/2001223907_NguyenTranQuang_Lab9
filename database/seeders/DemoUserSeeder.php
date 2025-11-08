<?php
// database/seeders/DemoUserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demoquang@huit.edu.vn'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'userquang@huit.edu.vn'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );
    }
}