@extends('layout')

@section('title', 'Record Attendance')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Record Attendance</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <form method="POST" action="{{ route('attendances.store') }}">
            @csrf

            <div class="mb-4">
                <label for="student_id" class="block font-semibold mb-2">Student</label>
                <select name="student_id" id="student_id" class="w-full px-4 py-2 border rounded @error('student_id') border-red-500 @enderror" required>
                    <option value="">Select a student</option>
                    @foreach(\App\Models\Student::all() as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="date" class="block font-semibold mb-2">Date</label>
                <input type="date" name="date" id="date" class="w-full px-4 py-2 border rounded @error('date') border-red-500 @enderror" value="{{ old('date') }}" required>
                @error('date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block font-semibold mb-2">Status</label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded @error('status') border-red-500 @enderror" required>
                    <option value="">Select status</option>
                    <option value="present" @selected(old('status') === 'present')>Present</option>
                    <option value="absent" @selected(old('status') === 'absent')>Absent</option>
                    <option value="late" @selected(old('status') === 'late')>Late</option>
                </select>
                @error('status') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="notes" class="block font-semibold mb-2">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-4 py-2 border rounded @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                @error('notes') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save</button>
                <a href="{{ route('attendances.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
