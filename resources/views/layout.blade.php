<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold"><a href="{{ route('dashboard') }}">Student Portal</a></h1>
            <div class="space-x-4">
                <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                <a href="{{ route('students.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Students</a>
                <a href="{{ route('grades.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Grades</a>
                <a href="{{ route('attendances.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Attendance</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        @if ($message = session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ $message }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2026 Student Attendance & Grade Portal</p>
    </footer>
</body>
</html>
