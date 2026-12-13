<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>Sign in - Clinic Management</title>

    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-sm">
        <div class="flex items-center justify-center gap-2 mb-6">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </span>
            <span class="text-xl font-bold text-gray-900">Clinic Management</span>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="bg-white shadow-sm rounded-xl p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <h1 class="text-lg font-semibold text-gray-900">Sign in</h1>
                <p class="mt-1 text-sm text-gray-500">Authorised clinic staff only.</p>
            </div>

            @error('username')
                <p role="alert" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</p>
            @enderror

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}"
                    class="mt-1 block w-full min-h-[42px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:outline-none"
                    autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password"
                    class="mt-1 block w-full min-h-[42px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:outline-none"
                    autocomplete="current-password" required>
            </div>

            <button type="submit"
                class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Sign in
            </button>
        </form>

        <p class="mt-4 text-center text-xs text-gray-500">
            Too many wrong attempts pauses sign-in for one minute.
        </p>
    </main>
</body>
</html>
