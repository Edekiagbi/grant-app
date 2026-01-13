<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\User;
use App\Models\Grant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $grant = Grant::factory()->create();
        $user = User::where('role', 'applicant')->first() ?: User::factory()->create(['role' => 'applicant']);

        return [
            'user_id' => $user->id,
            'grant_id' => $grant->id,
            'status' => $this->faker->randomElement(['submitted', 'under_review', 'approved', 'rejected']),
            'progress' => $this->faker->numberBetween(0, 100),
            'requested_amount' => $this->faker->numberBetween($grant->min_amount, $grant->max_amount),
            'application_data' => [
                'name' => $this->faker->name,
                'email' => $this->faker->email,
                'phone' => $this->faker->phoneNumber,
                'address' => $this->faker->address,
                'project_description' => $this->faker->paragraph(3),
            ],
            'review_notes' => $this->faker->optional(0.7)->sentence(),
            'submitted_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'reviewed_at' => $this->faker->optional(0.6)->dateTimeBetween('-2 months', 'now'),
        ];
    }
}