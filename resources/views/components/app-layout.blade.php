<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Clinic Management') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Sidebar Navigation -->
        <nav class="fixed top-0 left-0 h-full w-64 bg-white shadow-lg">
            <div class="flex items-center justify-center h-16 bg-indigo-600">
                <h1 class="text-white text-xl font-bold">Clinic Management</h1>
            </div>
            <div class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('patients.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('visits.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Visits</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('treatments.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Treatments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('medicines.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Medicines</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.overview') }}" class="flex items-center p-2 text-gray-700 hover:bg-gray-100 rounded">
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="ml-64">
            <!-- Page Header -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>