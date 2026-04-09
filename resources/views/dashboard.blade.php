@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- Total Students -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">TOTAL STUDENTS</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalStudents }}</p>
    </div>

    <!-- Average Grade -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">AVERAGE GRADE</h3>
        <p class="text-3xl font-bold text-green-600">{{ number_format($averageGrade, 2) }}</p>
    </div>

    <!-- Attendance Rate -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">ATTENDANCE RATE</h3>
        <p class="text-3xl font-bold text-purple-600">{{ number_format($attendanceRate, 1) }}%</p>
    </div>

    <!-- Failing Students -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">FAILING STUDENTS</h3>
        <p class="text-3xl font-bold text-red-600">{{ $failingStudents }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Grades -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Recent Grades</h2>
        @if($recentGrades->count() > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Student</th>
                        <th class="text-left py-2">Subject</th>
                        <th class="text-left py-2">Score</th>
                        <th class="text-left py-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentGrades as $grade)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2">{{ $grade->student->name }}</td>
                            <td class="py-2">{{ $grade->subject->name }}</td>
                            <td class="py-2 font-semibold">{{ $grade->score }}</td>
                            <td class="py-2">{{ $grade->date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No grades recorded yet.</p>
        @endif
    </div>

    <!-- Recent Attendances -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Recent Attendance</h2>
        @if($recentAttendances->count() > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Student</th>
                        <th class="text-left py-2">Date</th>
                        <th class="text-left py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAttendances as $attendance)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2">{{ $attendance->student->name }}</td>
                            <td class="py-2">{{ $attendance->date }}</td>
                            <td class="py-2">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($attendance->status === 'present') bg-green-100 text-green-800
                                    @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No attendance records yet.</p>
        @endif
    </div>
</div>
@endsection
