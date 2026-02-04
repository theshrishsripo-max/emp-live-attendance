<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="p-4 sm:p-8">

    <div class="max-w-4xl mx-auto">

        <h1 class="text-4xl font-bold text-gray-800 mb-8">Live Attendance</h1>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-semibold text-gray-700">Total Employees</h2>
                <p class="text-3xl font-bold text-gray-900">{{ $totalEmployees }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-semibold text-gray-700">Present</h2>
                <p class="text-3xl font-bold text-green-500">{{ $presentCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-lg font-semibold text-gray-700">Absent</h2>
                <p class="text-3xl font-bold text-red-500">{{ $absentCount }}</p>
            </div>
        </div>

        <!-- Add Employee Form and Date Selector -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Add Employee</h2>
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700">Name</label>
                        <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700">Email</label>
                        <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    </div>
                    <button type="submit" class="w-full bg-indigo-500 text-white py-2 px-4 rounded-md hover:bg-indigo-600">Add Employee</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Select Date</h2>
                <form method="GET" action="{{ route('employees.index') }}">
                    <input type="date" name="date" value="{{ $selectedDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <button type="submit" class="mt-4 w-full bg-indigo-500 text-white py-2 px-4 rounded-md hover:bg-indigo-600">View Attendance</button>
                </form>
            </div>
        </div>

        <!-- Employee List -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Employee List</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($employees as $employee)
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $employee->name }}</h3>
                        @if($employee->attendances->first())
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $employee->attendances->first()->status == 'Present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $employee->attendances->first()->status }}
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500">{{ $employee->email }}</p>
                    <div class="mt-4 flex justify-around">
                        <form action="{{ route('attendances.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <input type="hidden" name="date" value="{{ $selectedDate }}">
                            <input type="hidden" name="status" value="Present">
                            <button type="submit" class="bg-green-500 text-white py-1 px-3 rounded-md hover:bg-green-600">Present</button>
                        </form>
                        <form action="{{ route('attendances.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <input type="hidden" name="date" value="{{ $selectedDate }}">
                            <input type="hidden" name="status" value="Absent">
                            <button type="submit" class="bg-red-500 text-white py-1 px-3 rounded-md hover:bg-red-600">Absent</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</body>
</html>
