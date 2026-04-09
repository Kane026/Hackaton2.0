<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Level2Test extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_student_index_page_loads(): void
    {
        $response = $this->get(route('students.index'));
        $response->assertStatus(200);
        $response->assertViewIs('students.index');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_can_create_student(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'student_number' => 'STU001',
            'class_group' => '2A',
        ];

        $response = $this->post(route('students.store'), $data);
        
        $this->assertDatabaseHas('students', $data);
        $response->assertRedirect(route('students.index'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_can_view_student_profile(): void
    {
        $student = Student::factory()->create();
        
        $response = $this->get(route('students.show', $student));
        $response->assertStatus(200);
        $response->assertViewIs('students.show');
        $response->assertViewHas('student', $student);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_can_update_student(): void
    {
        $student = Student::factory()->create();
        $newData = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'student_number' => 'STU002',
            'class_group' => '3A',
        ];

        $response = $this->put(route('students.update', $student), $newData);
        
        $this->assertDatabaseHas('students', $newData);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();
        $studentId = $student->id;

        $response = $this->delete(route('students.destroy', $student));
        
        $this->assertDatabaseMissing('students', ['id' => $studentId]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_can_record_grade(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();

        $data = [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'score' => 8.5,
            'date' => now()->format('Y-m-d'),
            'notes' => 'Good work',
        ];

        $response = $this->post(route('grades.store'), $data);
        
        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level2')]
    public function test_grade_score_validation(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();

        $data = [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'score' => 15, // Invalid: > 10
            'date' => now()->format('Y-m-d'),
        ];

        $response = $this->post(route('grades.store'), $data);
        $response->assertSessionHasErrors('score');
    }
}
