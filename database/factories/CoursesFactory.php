<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courses>
 */
class CoursesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_name' => fake()->name(),
            'course_description' => fake()->text(),
            'course_price' => fake()->numberBetween(1,10),
            'trainer_id' => fake()->numberBetween(1, 2),
            'course_image' => fake()->image(),
        ];
    }
}
