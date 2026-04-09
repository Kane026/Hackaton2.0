<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'score' => $this->faker->numberBetween(1, 10) + $this->faker->numberBetween(0, 9) / 10,
            'date' => $this->faker->dateTimeThisYear(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
