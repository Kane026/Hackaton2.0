@extends('layout')

@section('title', 'Grades')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Grades</h1>
    <a href="{{ route('grades.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Grade
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="text-left px-6 py-3 font-semibold">Student</th>
                <th class="text-left px-6 py-3 font-semibold">Subject</th>
                <th class="text-left px-6 py-3 font-semibold">Score</th>
                <th class="text-left px-6 py-3 font-semibold">Date</th>
                <th class="text-left px-6 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $grade)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $grade->student->name }}</td>
                    <td class="px-6 py-4">{{ $grade->subject->name }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $grade->score }}</td>
                    <td class="px-6 py-4">{{ $grade->date }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('grades.show', $grade) }}" class="text-blue-600 hover:underline">View</a>
                        <a href="{{ route('grades.edit', $grade) }}" class="text-green-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('grades.destroy', $grade) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No grades found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $grades->links() }}
</div>
@endsection
