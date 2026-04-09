<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Level1Test extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_students_table_exists(): void
    {
        $this->assertTrue(\Schema::hasTable('students'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_students_table_has_required_columns(): void
    {
        $this->assertTrue(\Schema::hasColumns('students', ['id', 'name', 'email', 'student_number', 'class_group', 'created_at', 'updated_at']));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_subjects_table_exists(): void
    {
        $this->assertTrue(\Schema::hasTable('subjects'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_subjects_table_has_required_columns(): void
    {
        $this->assertTrue(\Schema::hasColumns('subjects', ['id', 'name', 'code', 'teacher_name', 'created_at', 'updated_at']));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_grades_table_exists(): void
    {
        $this->assertTrue(\Schema::hasTable('grades'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_grades_table_has_required_columns(): void
    {
        $this->assertTrue(\Schema::hasColumns('grades', ['id', 'student_id', 'subject_id', 'score', 'date', 'notes', 'created_at', 'updated_at']));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_attendances_table_exists(): void
    {
        $this->assertTrue(\Schema::hasTable('attendances'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_attendances_table_has_required_columns(): void
    {
        $this->assertTrue(\Schema::hasColumns('attendances', ['id', 'student_id', 'date', 'status', 'notes', 'created_at', 'updated_at']));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_student_has_many_grades(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        
        Grade::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);

        $this->assertCount(1, $student->grades);
        $this->assertInstanceOf(Grade::class, $student->grades->first());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level1')]
    public function test_student_has_many_attendances(): void
    {
        $student = Student::factory()->create();
        
        Attendance::factory()->create([
            'student_id' => $student->id,
        ]);

        $this->assertCount(1, $student->attendances);
        $this->assertInstanceOf(Attendance::class, $student->attendances->first());
    }
}
