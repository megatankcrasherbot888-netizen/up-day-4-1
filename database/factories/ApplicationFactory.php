<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use App\Models\Application;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'desired_start_date' => now()->addDays(fake()->numberBetween(3, 30))->toDateString(),
            'preferred_time' => fake()->randomElement(PreferredTime::cases()),
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'status' => ApplicationStatus::New,
            'admin_comment' => null,
        ];
    }

    /**
     * Mark the application as in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::InProgress,
        ]);
    }

    /**
     * Mark the application as completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ApplicationStatus::Completed,
        ]);
    }
}
