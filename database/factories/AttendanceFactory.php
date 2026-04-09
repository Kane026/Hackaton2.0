<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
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
            'date' => $this->faker->dateTimeThisYear(),
            'status' => $this->faker->randomElement(['present', 'absent', 'late']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
