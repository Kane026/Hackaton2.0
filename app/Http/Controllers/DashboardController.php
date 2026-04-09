<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total students
        $totalStudents = Student::count();

        // Average grade (across all grades)
        $averageGrade = Grade::avg('score') ?? 0;

        // Attendance rate (percentage of 'present' status)
        $totalAttendances = Attendance::count();
        $presentCount = Attendance::where('status', 'present')->count();
        $attendanceRate = $totalAttendances > 0 ? ($presentCount / $totalAttendances) * 100 : 0;

        // Failing students (score < 5.5)
        $failingStudents = Student::whereHas('grades', function ($query) {
            $query->where('score', '<', 5.5);
        })->distinct()->count();

        // Recent grades
        $recentGrades = Grade::with(['student', 'subject'])
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        // Recent attendances
        $recentAttendances = Attendance::with('student')
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalStudents',
            'averageGrade',
            'attendanceRate',
            'failingStudents',
            'recentGrades',
            'recentAttendances'
        ));
    }
}
