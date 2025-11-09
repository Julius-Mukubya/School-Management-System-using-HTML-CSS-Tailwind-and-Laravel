<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'School Management System') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Styles & Scripts -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Left Side - Branding (50% width) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 to-blue-800 dark:from-blue-700 dark:to-blue-900 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>

            <!-- Content -->
            <div class="relative flex flex-col justify-center items-center text-white p-12 z-10">
                <div class="max-w-md text-center">
                    <div class="mb-8">
                        <span class="material-symbols-outlined text-9xl">school</span>
                    </div>
                    <h2 class="text-4xl font-bold mb-4">School Management System</h2>
                    <p class="text-xl text-blue-100 mb-8">
                        Streamline your school operations with our comprehensive management platform
                    </p>
                    <div class="grid grid-cols-2 gap-4 text-left">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-2xl">check_circle</span>
                            <div>
                                <p class="font-semibold">Student Management</p>
                                <p class="text-sm text-blue-100">Track and manage student records</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-2xl">check_circle</span>
                            <div>
                                <p class="font-semibold">Attendance Tracking</p>
                                <p class="text-sm text-blue-100">Monitor daily attendance</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-2xl">check_circle</span>
                            <div>
                                <p class="font-semibold">Grade Management</p>
                                <p class="text-sm text-blue-100">Manage assessments and grades</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-2xl">check_circle</span>
                            <div>
                                <p class="font-semibold">Financial Reports</p>
                                <p class="text-sm text-blue-100">Track fees and payments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form (50% width) -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-4 sm:px-6 lg:px-20 xl:px-24 bg-white dark:bg-gray-800">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <!-- Dark Mode Toggle -->
                <div class="flex justify-end mb-8">
                    <button id="darkModeToggle" class="rounded-lg p-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 transition-all">
                        <span class="material-symbols-outlined" id="darkModeIcon">dark_mode</span>
                    </button>
                </div>

                <!-- Logo -->
                <div class="flex items-center justify-center mb-8">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-4xl text-white">school</span>
                    </div>
                </div>

                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-2">Welcome Back</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Sign in to access your dashboard</p>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const html = document.documentElement;
            
            const currentTheme = localStorage.getItem('theme') || 'light';
            
            if (currentTheme === 'dark') {
                html.classList.add('dark');
                darkModeIcon.textContent = 'light_mode';
            }
            
            darkModeToggle.addEventListener('click', function() {
                html.classList.toggle('dark');
                const isDark = html.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                darkModeIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
            });
        });
    </script>
</body>
</html>
