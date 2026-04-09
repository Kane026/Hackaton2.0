@extends('layout')

@section('title', 'Grade Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Grade Details</h1>
        <div class="space-x-2">
            <a href="{{ route('grades.edit', $grade) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Edit</a>
            <a href="{{ route('grades.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Back</a>
        </div>
    </div>

    <div class="bg-white p-8 rounded-lg shadow">
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-gray-500 text-sm">Student</p>
                <p class="text-lg font-semibold">{{ $grade->student->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Subject</p>
                <p class="text-lg font-semibold">{{ $grade->subject->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Score</p>
                <p class="text-2xl font-bold text-blue-600">{{ $grade->score }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Date</p>
                <p class="text-lg font-semibold">{{ $grade->date }}</p>
            </div>
        </div>

        @if($grade->notes)
            <div class="mb-6 p-4 bg-gray-100 rounded">
                <p class="text-gray-500 text-sm">Notes</p>
                <p>{{ $grade->notes }}</p>
            </div>
        @endif

        <div class="flex gap-4">
            <a href="{{ route('grades.edit', $grade) }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Edit</a>
            <form method="POST" action="{{ route('grades.destroy', $grade) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
