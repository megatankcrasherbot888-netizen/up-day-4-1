<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_category_id' => CourseCategory::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'duration_hours' => fake()->randomElement([40, 72, 144, 256]),
            'price' => fake()->randomFloat(2, 4500, 35000),
            'image_path' => 'images/course-qualification-1.jpg',
            'is_active' => true,
        ];
    }
}
