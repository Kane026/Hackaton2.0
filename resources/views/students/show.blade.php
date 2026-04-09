@extends('layout')

@section('title', 'Student Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">{{ $student->name }}</h1>
        <div class="space-x-2">
            <a href="{{ route('students.edit', $student) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Edit</a>
            <a href="{{ route('students.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Back</a>
        </div>
    </div>

    <!-- Student Info Card -->
    <div class="bg-white p-6 rounded-lg shadow mb-8">
        <h2 class="text-xl font-bold mb-4">Student Information</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-500 text-sm">Email</p>
                <p class="font-semibold">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Student Number</p>
                <p class="font-semibold">{{ $student->student_number }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Class Group</p>
                <p class="font-semibold">{{ $student->class_group }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Member Since</p>
                <p class="font-semibold">{{ $student->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Grades -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Grades</h2>
            @if($student->grades->count() > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Subject</th>
                            <th class="text-left py-2">Score</th>
                            <th class="text-left py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->grades as $grade)
                            <tr class="border-b hover:bg-gray-50">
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

        <!-- Attendance -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Attendance History</h2>
            @if($student->attendances->count() > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Date</th>
                            <th class="text-left py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->attendances as $attendance)
                            <tr class="border-b hover:bg-gray-50">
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
</div>
@endsection
