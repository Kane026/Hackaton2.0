@extends('layout')

@section('title', 'Attendance Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Attendance Details</h1>
        <div class="space-x-2">
            <a href="{{ route('attendances.edit', $attendance) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Edit</a>
            <a href="{{ route('attendances.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Back</a>
        </div>
    </div>

    <div class="bg-white p-8 rounded-lg shadow">
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-gray-500 text-sm">Student</p>
                <p class="text-lg font-semibold">{{ $attendance->student->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Date</p>
                <p class="text-lg font-semibold">{{ $attendance->date }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <p class="text-lg font-semibold">
                    <span class="px-3 py-1 rounded text-sm font-semibold
                        @if($attendance->status === 'present') bg-green-100 text-green-800
                        @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
            </div>
        </div>

        @if($attendance->notes)
            <div class="mb-6 p-4 bg-gray-100 rounded">
                <p class="text-gray-500 text-sm">Notes</p>
                <p>{{ $attendance->notes }}</p>
            </div>
        @endif

        <div class="flex gap-4">
            <a href="{{ route('attendances.edit', $attendance) }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Edit</a>
            <form method="POST" action="{{ route('attendances.destroy', $attendance) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
