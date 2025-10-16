<?php

namespace Database\Factories;

use App\Models\User;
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
            'title' => fake()->sentence(),
            'description' => fake()->randomHtml(),
            'status' => fake()->randomElement(['open', 'closed']),
            'technologies' => fake()->randomElements(
                ['react', 'vue', 'nextjs', 'typescript', 'php', 'java', 'python'],
                fake()->numberBetween(1, 5)),
            'ends_at' => fake()->dateTimeBetween('now', '+3 days'),
            'created_by' => fn () => User::query()->inRandomOrder()->first()->id ?? User::factory(),
        ];
    }
}
