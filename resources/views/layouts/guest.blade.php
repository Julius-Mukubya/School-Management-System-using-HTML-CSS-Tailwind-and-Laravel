<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">
    <div class="flex flex-col items-center justify-center flex-1 px-6 py-12">
        <!-- Branding / Logo -->
        <div class="mb-8 text-center">
            <a href="{{ url('/') }}" class="flex flex-col items-center space-y-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-16 rounded-full shadow-md">
                <h1 class="text-2xl font-bold text-yellow-600">{{ config('app.name', 'Laravel') }}</h1>
            </a>
        </div>

        <!-- Main Card -->
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8 border border-yellow-100">
            {{ $slot }}
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 text-center text-sm text-gray-500">
        © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
    </footer>
</body>
</html>
