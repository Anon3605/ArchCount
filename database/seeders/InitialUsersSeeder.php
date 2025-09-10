<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;  // Use Hash instead of bcrypt for best practice

class InitialUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'IT Analyst',
            'email' => 'it_analyst@archcount.local',
            'password' => Hash::make('changeMe123!'),
            'role' => 'it_analyst',
            'display_name' => 'IT Analyst',
        ]);
    }
}