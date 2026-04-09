@extends('layout')

@section('title', 'Edit Student')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Edit Student</h1>

    <div class="bg-white p-8 rounded-lg shadow">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block font-semibold mb-2">Name</label>
                <input type="text" name="name" id="name" class="w-full px-4 py-2 border rounded @error('name') border-red-500 @enderror" value="{{ old('name', $student->name) }}">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block font-semibold mb-2">Email</label>
                <input type="email" name="email" id="email" class="w-full px-4 py-2 border rounded @error('email') border-red-500 @enderror" value="{{ old('email', $student->email) }}">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="student_number" class="block font-semibold mb-2">Student Number</label>
                <input type="text" name="student_number" id="student_number" class="w-full px-4 py-2 border rounded @error('student_number') border-red-500 @enderror" value="{{ old('student_number', $student->student_number) }}">
                @error('student_number') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="class_group" class="block font-semibold mb-2">Class Group</label>
                <input type="text" name="class_group" id="class_group" class="w-full px-4 py-2 border rounded @error('class_group') border-red-500 @enderror" value="{{ old('class_group', $student->class_group) }}">
                @error('class_group') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
                <a href="{{ route('students.show', $student) }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
