<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'PRJ-' . fake()->unique()->numberBetween(1, 999),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'created_by' => User::where('role', 'manager')->inRandomOrder()->first()->id ?? User::factory()->create(['role' => 'manager'])->id,
        ];
    }
}
