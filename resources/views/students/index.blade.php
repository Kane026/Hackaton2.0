@extends('layout')

@section('title', 'Students')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Students</h1>
    <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Student
    </a>
</div>

<!-- Filter by Class Group -->
<div class="mb-6 bg-white p-4 rounded-lg shadow">
    <form method="GET" action="{{ route('students.index') }}" class="flex gap-4 items-center">
        <label for="class_group" class="font-semibold">Filter by Class Group:</label>
        <select name="class_group" id="class_group" class="px-4 py-2 border rounded">
            <option value="">All Classes</option>
            @foreach($classGroups as $group)
                <option value="{{ $group }}" @selected($classGroup === $group)>
                    {{ $group }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Filter</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="text-left px-6 py-3 font-semibold">Name</th>
                <th class="text-left px-6 py-3 font-semibold">Email</th>
                <th class="text-left px-6 py-3 font-semibold">Student Number</th>
                <th class="text-left px-6 py-3 font-semibold">Class Group</th>
                <th class="text-left px-6 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $student->name }}</td>
                    <td class="px-6 py-4">{{ $student->email }}</td>
                    <td class="px-6 py-4">{{ $student->student_number }}</td>
                    <td class="px-6 py-4">{{ $student->class_group }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('students.show', $student) }}" class="text-blue-600 hover:underline">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="text-green-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $students->links() }}
</div>
@endsection
