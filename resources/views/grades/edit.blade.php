@extends('layout')

@section('title', 'Edit Grade')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Edit Grade</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <form method="POST" action="{{ route('grades.update', $grade) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="student_id" class="block font-semibold mb-2">Student</label>
                <select name="student_id" id="student_id" class="w-full px-4 py-2 border rounded @error('student_id') border-red-500 @enderror" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id', $grade->student_id) == $student->id)>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="subject_id" class="block font-semibold mb-2">Subject</label>
                <select name="subject_id" id="subject_id" class="w-full px-4 py-2 border rounded @error('subject_id') border-red-500 @enderror" required>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', $grade->subject_id) == $subject->id)>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
                @error('subject_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="score" class="block font-semibold mb-2">Score (1.0 - 10.0)</label>
                <input type="number" name="score" id="score" step="0.1" min="1" max="10" class="w-full px-4 py-2 border rounded @error('score') border-red-500 @enderror" value="{{ old('score', $grade->score) }}" required>
                @error('score') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="date" class="block font-semibold mb-2">Date</label>
                <input type="date" name="date" id="date" class="w-full px-4 py-2 border rounded @error('date') border-red-500 @enderror" value="{{ old('date', $grade->date) }}" required>
                @error('date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="notes" class="block font-semibold mb-2">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-4 py-2 border rounded @error('notes') border-red-500 @enderror">{{ old('notes', $grade->notes) }}</textarea>
                @error('notes') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
                <a href="{{ route('grades.show', $grade) }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
