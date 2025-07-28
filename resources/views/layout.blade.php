<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Clinic Management') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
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
                        <a href="{{ route('dashboard') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('patients.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('visits.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Visits</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('medicines.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Medicines</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('treatments.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Treatments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('payments.index') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Payments</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.overview') }}" class="flex items-center p-2 text-gray-700 hover:bg-indigo-50 rounded-lg">
                            <span class="ml-3">Reports</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="ml-64 p-8">
            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Page Content -->
            <main class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Keyboard Shortcuts -->
    <script>
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey) {
                switch(e.key.toLowerCase()) {
                    case 'n': // New Patient
                        e.preventDefault();
                        window.location.href = '{{ route("patients.create") }}';
                        break;
                    case 'v': // New Visit
                        e.preventDefault();
                        window.location.href = '{{ route("visits.create") }}';
                        break;
                    case 'm': // Medicine Stock
                        e.preventDefault();
                        window.location.href = '{{ route("medicines.index") }}';
                        break;
                    case 't': // New Treatment
                        e.preventDefault();
                        window.location.href = '{{ route("treatments.create") }}';
                        break;
                    case 'u': // Unpaid Patients
                        e.preventDefault();
                        window.location.href = '{{ route("payments.pending") }}';
                        break;
                    case 'r': // Reports
                        e.preventDefault();
                        window.location.href = '{{ route("reports.overview") }}';
                        break;
                }
            }
        });
    </script>

    @livewireScripts
</body>
</html>