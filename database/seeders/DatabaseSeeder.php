<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH101', 'teacher_name' => 'John Smith'],
            ['name' => 'English', 'code' => 'ENG101', 'teacher_name' => 'Mary Johnson'],
            ['name' => 'Science', 'code' => 'SCI101', 'teacher_name' => 'Robert Brown'],
            ['name' => 'History', 'code' => 'HIS101', 'teacher_name' => 'Lisa Davis'],
            ['name' => 'Physical Education', 'code' => 'PE101', 'teacher_name' => 'Michael Wilson'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        // Create 20 students
        $classGroups = ['A1', 'A2', 'B1', 'B2'];
        $students = [];

        for ($i = 1; $i <= 20; $i++) {
            $students[] = Student::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'student_number' => "STU" . str_pad($i, 5, '0', STR_PAD_LEFT),
                'class_group' => $classGroups[($i - 1) % count($classGroups)],
            ]);
        }

        // Create random grades for each student
        $subjects = Subject::all();
        $today = now();

        foreach ($students as $student) {
            foreach ($subjects as $subject) {
                // Create 3-5 grades per student per subject
                for ($j = 0; $j < rand(3, 5); $j++) {
                    Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'score' => rand(1, 10) + rand(0, 9) / 10, // Random score from 1.0 to 10.9, rounded to 1 decimal
                        'date' => $today->copy()->subDays(rand(0, 90)),
                        'notes' => rand(0, 1) ? 'Good progress' : null,
                    ]);
                }
            }
        }

        // Create random attendance records
        $statusOptions = ['present', 'absent', 'late'];

        foreach ($students as $student) {
            // Create attendance for 30 days
            for ($day = 0; $day < 30; $day++) {
                Attendance::create([
                    'student_id' => $student->id,
                    'date' => $today->copy()->subDays($day),
                    'status' => $statusOptions[array_rand($statusOptions)],
                    'notes' => rand(0, 3) ? null : 'Sick leave',
                ]);
            }
        }
    }
}
