<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>School Management Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" crossorigin rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
    body {
        font-family: 'Inter', sans-serif;
    }

    /* Brand Colors */
    .bg-brand { background-color: #be9a6c; }
    .bg-brand-dark { background-color: #a68558; }
    .bg-brand-darker { background-color: #8e7044; }
    .text-brand { color: #be9a6c; }
    .text-brand-light { color: #d4b894; }
    .border-brand { border-color: #be9a6c; }
    .ring-brand { --tw-ring-color: #be9a6c; }
    .focus\:ring-brand:focus { --tw-ring-color: #be9a6c; }
    .focus\:border-brand:focus { border-color: #be9a6c; }
    .hover\:bg-brand-dark:hover { background-color: #a68558; }
    .hover\:text-brand-dark:hover { color: #a68558; }
    
    /* Teal Accent Colors */
    .bg-teal { background-color: #3b9b9b; }
    .bg-teal-dark { background-color: #2d7a7a; }
    .text-teal { color: #3b9b9b; }
    .text-teal-dark { color: #2d7a7a; }
    .border-teal { border-color: #3b9b9b; }
    .hover\:bg-teal-dark:hover { background-color: #2d7a7a; }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-thumb {
        background-color: rgba(190, 154, 108, 0.4);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background-color: rgba(190, 154, 108, 0.6);
    }
    </style>
    <script>
    tailwind.config = {
        darkMode: 'class', // Enable class-based dark mode for Tailwind
    };
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex overflow-hidden">

    @include('partials.sidebar')

    <!-- Main Content -->
    <main
        class="flex-1 flex flex-col h-screen overflow-y-auto bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-white transition-colors duration-300">

        <!-- Header -->
        <header class="flex items-center justify-between bg-white dark:bg-gray-800 p-4 shadow-md md:px-6">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle-open" class="md:hidden">
                    <span class="material-symbols-outlined text-gray-800 dark:text-gray-100">menu</span>
                </button>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Dashboard Overview</h2>
            </div>
            <div class="flex items-center gap-4">
                <!-- Dark Mode Toggle -->
                <button id="dark-mode-toggle" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <span class="material-symbols-outlined text-gray-700 dark:text-gray-200"
                        id="dark-mode-icon">dark_mode</span>
                </button>
                <!-- Notifications -->
                <a href="{{ route('announcements.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="View Announcements">
                    <span class="material-symbols-outlined text-gray-700 dark:text-gray-200">notifications</span>
                </a>
                <!-- User Profile -->
                <a href="{{ route('profile.show') }}" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <div class="w-8 h-8 rounded-full bg-[#be9a6c] flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">
                            {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                        </span>
                    </div>
                    <p class="text-sm font-medium text-gray-800 dark:text-gray-100 hidden sm:block">{{ auth()->user()->username }}</p>
                </a>
            </div>
        </header>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Sidebar toggle
    const sidebar = document.getElementById("sidebar");
    const openBtn = document.getElementById("sidebar-toggle-open");
    const closeBtn = document.getElementById("sidebar-toggle");

    openBtn.addEventListener("click", () => sidebar.classList.toggle("-translate-x-full"));
    closeBtn.addEventListener("click", () => sidebar.classList.toggle("-translate-x-full"));

    // Dark mode toggle
    const darkModeToggle = document.getElementById("dark-mode-toggle");
    const darkModeIcon = document.getElementById("dark-mode-icon");

    // Initialize theme based on localStorage or system preference
    const initializeTheme = () => {
        const savedTheme = localStorage.getItem("theme");
        const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

        if (savedTheme === "dark" || (!savedTheme && prefersDark)) {
            document.documentElement.classList.add("dark");
            darkModeIcon.textContent = "light_mode";
        } else {
            document.documentElement.classList.remove("dark");
            darkModeIcon.textContent = "dark_mode";
        }
    };

    // Run initialization on page load
    initializeTheme();

    // Toggle theme on button click
    darkModeToggle.addEventListener("click", () => {
        document.documentElement.classList.toggle("dark");
        const isDark = document.documentElement.classList.contains("dark");
        localStorage.setItem("theme", isDark ? "dark" : "light");
        darkModeIcon.textContent = isDark ? "light_mode" : "dark_mode";
    });

    // Prevent back button to login after authentication
    @auth
    (function() {
        window.history.forward();
        function noBack() {
            window.history.forward();
        }
        window.onload = noBack;
        window.onpageshow = function(evt) {
            if (evt.persisted) noBack();
        };
        window.onunload = function() {
            void(0);
        };
    })();
    @endauth
    </script>

    @stack('scripts')
</body>

</html>