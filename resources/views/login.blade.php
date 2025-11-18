<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>School Management System - Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script>
    tailwind.config = {
        darkMode: "class",
    }
    </script>
    <style>
    body {
        font-family: 'Inter', sans-serif;
    }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            <a href="/" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-[#be9a6c] dark:hover:text-[#be9a6c] transition-colors inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Home
            </a>
            <button id="darkModeToggle" class="rounded-lg p-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 transition-all">
                <span class="material-symbols-outlined" id="darkModeIcon">dark_mode</span>
            </button>
        </div>
    </header>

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
  
  const passwordToggle = document.getElementById('passwordToggle');
  const passwordInput = document.getElementById('password');
  
  if (passwordToggle) {
    passwordToggle.addEventListener('click', function() {
      const type = passwordInput.type === 'password' ? 'text' : 'password';
      passwordInput.type = type;
      passwordToggle.querySelector('.material-symbols-outlined').textContent = 
        type === 'password' ? 'visibility' : 'visibility_off';
    });
  }
});
</script>

    <div class="flex flex-col items-center justify-center min-h-[calc(100vh-73px)] p-4">
        <div class="w-full max-w-md">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-[#be9a6c] rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-4xl text-white">school</span>
                    </div>
                </div>

                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">Welcome Back</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Sign in to access your dashboard</p>
                </div>

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <p class="text-red-700 dark:text-red-300 text-sm">{{ $errors->first() }}</p>
                </div>
                @endif

                <form action="{{ route('login.post') }}" class="space-y-6" method="POST">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="email">
                            Email
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">email</span>
                            <input
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-[#be9a6c] focus:border-[#be9a6c]"
                                id="email" name="email" placeholder="Enter your email" required type="email" value="{{ old('email') }}" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="password">
                            Password
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">lock</span>
                            <input
                                class="w-full pl-10 pr-12 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-[#be9a6c] focus:border-[#be9a6c]"
                                id="password" name="password" placeholder="Enter your password" required type="password" />
                            <button type="button" id="passwordToggle" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input
                                class="h-4 w-4 text-[#be9a6c] focus:ring-[#be9a6c] border-gray-300 dark:border-gray-600 rounded"
                                id="remember" name="remember" type="checkbox" />
                            <label class="ml-2 block text-sm text-gray-700 dark:text-gray-300" for="remember">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div>
                        <button
                            class="w-full flex justify-center items-center gap-2 py-2 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-[#be9a6c] hover:bg-[#a68558] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#be9a6c] transition-all"
                            type="submit">
                            <span class="material-symbols-outlined text-sm">login</span>
                            Sign In
                        </button>
                    </div>
                </form>