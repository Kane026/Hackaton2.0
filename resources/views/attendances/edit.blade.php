@extends('layout')

@section('title', 'Edit Attendance')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Edit Attendance</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <form method="POST" action="{{ route('attendances.update', $attendance) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="student_id" class="block font-semibold mb-2">Student</label>
                <select name="student_id" id="student_id" class="w-full px-4 py-2 border rounded @error('student_id') border-red-500 @enderror" required>
                    @foreach(\App\Models\Student::all() as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id', $attendance->student_id) == $student->id)>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="date" class="block font-semibold mb-2">Date</label>
                <input type="date" name="date" id="date" class="w-full px-4 py-2 border rounded @error('date') border-red-500 @enderror" value="{{ old('date', $attendance->date) }}" required>
                @error('date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block font-semibold mb-2">Status</label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded @error('status') border-red-500 @enderror" required>
                    <option value="present" @selected(old('status', $attendance->status) === 'present')>Present</option>
                    <option value="absent" @selected(old('status', $attendance->status) === 'absent')>Absent</option>
                    <option value="late" @selected(old('status', $attendance->status) === 'late')>Late</option>
                </select>
                @error('status') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="notes" class="block font-semibold mb-2">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-4 py-2 border rounded @error('notes') border-red-500 @enderror">{{ old('notes', $attendance->notes) }}</textarea>
                @error('notes') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
                <a href="{{ route('attendances.show', $attendance) }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
