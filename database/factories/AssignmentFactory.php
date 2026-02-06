<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Assignment>
 */
class AssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['pending', 'in_progress', 'completed', 'late'];

        return [
            'student_id' => User::where('role', 'user')->inRandomOrder()->first()->id,
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(3),
            'due_date' => $this->faker->dateTimeBetween('now', '+30 days'),
            'status' => $this->faker->randomElement($statuses),
            'score' => $this->faker->optional(0.5)->numberBetween(0, 100),
            'feedback' => $this->faker->optional(0.3)->paragraph(),
            'submitted_at' => function (array $attributes) {
                return $attributes['status'] === 'completed'
                    ? $this->faker->dateTimeBetween('-7 days', 'now')
                    : null;
            },
        ];
    }
}
