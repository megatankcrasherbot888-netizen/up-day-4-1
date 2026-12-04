<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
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
            'application_id' => Application::factory()->completed(),
            'course_id' => Course::factory(),
            'rating' => fake()->numberBetween(4, 5),
            'comment' => fake()->paragraph(),
        ];
    }
}
