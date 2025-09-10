<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $manager = User::where('role', 'manager')->first(); // Assumes a manager exists
        Project::create([
            'title' => 'Sample Project 1',
            'created_by' => $manager->id ?? 10, // Use logged-in user ID (10) if manager not found
        ]);
    }
}