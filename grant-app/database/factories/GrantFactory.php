<?php

namespace Database\Factories;

use App\Models\Grant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grant>
 */
class GrantFactory extends Factory
{
    protected $model = Grant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'type' => $this->faker->randomElement(['personal', 'student', 'business']),
            'min_amount' => $this->faker->numberBetween(500, 5000),
            'max_amount' => $this->faker->numberBetween(10000, 50000),
            'eligibility_criteria' => $this->faker->paragraph(2),
            'requirements' => $this->faker->paragraph(2),
            'application_deadline' => $this->faker->dateTimeBetween('now', '+6 months'),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}