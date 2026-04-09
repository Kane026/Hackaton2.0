<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Level3Test extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level3')]
    public function test_dashboard_page_loads(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level3')]
    public function test_dashboard_shows_total_students(): void
    {
        Student::factory()->count(5)->create();

        $response = $this->get(route('dashboard'));
        $response->assertViewHas('totalStudents', 5);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level3')]
    public function test_dashboard_calculates_average_grade(): void
    {
        $student = Student::factory()->create();
        $subject = Subject::factory()->create();
        
        Grade::factory()->create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 8.0]);
        Grade::factory()->create(['student_id' => $student->id, 'subject_id' => $subject->id, 'score' => 6.0]);

        $response = $this->get(route('dashboard'));
        
        // Average should be 7.0
        $this->assertEquals(7.0, $response->viewData('averageGrade'));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level3')]
    public function test_dashboard_calculates_attendance_rate(): void
    {
        $student = Student::factory()->create();
        
        Attendance::factory()->create(['student_id' => $student->id, 'status' => 'present']);
        Attendance::factory()->create(['student_id' => $student->id, 'status' => 'present']);
        Attendance::factory()->create(['student_id' => $student->id, 'status' => 'absent']);

        $response = $this->get(route('dashboard'));
        
        // 2 out of 3 = 66.67%
        $attendanceRate = $response->viewData('attendanceRate');
        $this->assertGreaterThan(66, $attendanceRate);
        $this->assertLessThan(67, $attendanceRate);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\Group('Level3')]
    public function test_dashboard_counts_failing_students(): void
    {
        $failingStudent = Student::factory()->create();
        $passingStudent = Student::factory()->create();
        $subject = Subject::factory()->create();

        Grade::factory()->create(['student_id' => $failingStudent->id, 'subject_id' => $subject->id, 'score' => 5.0]);
        Grade::factory()->create(['student_id' => $passingStudent->id, 'subject_id' => $subject->id, 'score' => 7.0]);

        $response = $this->get(route('dashboard'));
        
        $this->assertEquals(1, $response->viewData('failingStudents'));
    }
}
