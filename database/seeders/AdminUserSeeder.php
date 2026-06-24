<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [ 'email' => 'admin@captainmount.com' ],
            [
                'name' => 'Admin',
                'email' => 'admin@captainmount.com',
                // Hardcoded password for development convenience
                'password' => Hash::make('password123'),
            ]
        );
    }
}
