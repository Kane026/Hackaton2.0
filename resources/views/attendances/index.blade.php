@extends('layout')

@section('title', 'Attendance')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Attendance</h1>
    <a href="{{ route('attendances.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Record Attendance
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="text-left px-6 py-3 font-semibold">Student</th>
                <th class="text-left px-6 py-3 font-semibold">Date</th>
                <th class="text-left px-6 py-3 font-semibold">Status</th>
                <th class="text-left px-6 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $attendance->student->name }}</td>
                    <td class="px-6 py-4">{{ $attendance->date }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            @if($attendance->status === 'present') bg-green-100 text-green-800
                            @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('attendances.show', $attendance) }}" class="text-blue-600 hover:underline">View</a>
                        <a href="{{ route('attendances.edit', $attendance) }}" class="text-green-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('attendances.destroy', $attendance) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No attendance records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $attendances->links() }}
</div>
@endsection
