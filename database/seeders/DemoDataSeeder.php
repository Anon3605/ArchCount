<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\Entry;
use App\Models\Announcement;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Managers
        User::factory(2)->create(['role' => 'manager']);

        // Architects
        $architects = User::factory(5)->create(['role' => 'architect']);

        // Projects
        $projects = Project::factory(3)->create();
        foreach ($projects as $project) {
            $project->architects()->attach($architects->random(3));
        }

        // Entries
        foreach ($projects as $project) {
            foreach ($project->architects as $arch) {
                Entry::factory(5)->create([
                    'project_id' => $project->id,
                    'architect_id' => $arch->id,
                    'type' => fake()->randomElement(['revenue', 'expense']),
                ]);
            }
        }

        // Announcements
        Announcement::factory(3)->create([
            'created_by' => User::where('role', 'manager')->first()->id,
        ]);
    }
}