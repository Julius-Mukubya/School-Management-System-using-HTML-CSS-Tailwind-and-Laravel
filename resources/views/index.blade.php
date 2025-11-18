<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>School Management System</title>
    <script src="https://cdn.tailwindcss.com?plugins=container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    primary: "#1173d4",
                    "background-light": "#f6f7f8",
                    "background-dark": "#101922",
                },
                fontFamily: {
                    display: ["Inter"],
                },
                borderRadius: {
                    DEFAULT: "0.25rem",
                    lg: "0.5rem",
                    xl: "0.75rem",
                    full: "9999px"
                },
            },
        },
    };
    </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">
    <script>
    // Dark mode toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeToggleMobile = document.getElementById('darkModeToggleMobile');
        const html = document.documentElement;
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const sunIconMobile = document.getElementById('sunIconMobile');
        const moonIconMobile = document.getElementById('moonIconMobile');

        // Check for saved theme preference or default to light mode
        const currentTheme = localStorage.getItem('theme') || 'light';

        if (currentTheme === 'dark') {
            html.classList.add('dark');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
            sunIconMobile.classList.add('hidden');
            moonIconMobile.classList.remove('hidden');
        }

        function toggleDarkMode() {
            html.classList.toggle('dark');

            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
                sunIconMobile.classList.add('hidden');
                moonIconMobile.classList.remove('hidden');
            } else {
                localStorage.setItem('theme', 'light');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
                sunIconMobile.classList.remove('hidden');
                moonIconMobile.classList.add('hidden');
            }
        }

        darkModeToggle.addEventListener('click', toggleDarkMode);
        darkModeToggleMobile.addEventListener('click', toggleDarkMode);
    });

    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    });
    </script>
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <header
            class="sticky top-0 z-10 w-full bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm border-b border-background-dark/10 dark:border-background-light/10">
            <div class="container mx-auto flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <svg class="h-8 w-8 text-primary" fill="none" viewBox="0 0 48 48"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd"
                            d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z"
                            fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                    <h2 class="text-xl font-bold text-background-dark dark:text-background-light">School Management
                        System</h2>
                </div>
                <nav class="hidden md:flex items-center gap-8">
                    <a class="text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">Home</a>
                    <a class="text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">About</a>
                    <a class="text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">Contact</a>
                    <a href="login">
                        <button
                            class="rounded-lg h-10 px-5 bg-primary text-sm font-bold text-white transition-opacity hover:opacity-90">
                            Log In
                        </button>
                    </a>
                    <button id="darkModeToggle"
                        class="rounded-lg p-2 text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        aria-label="Toggle dark mode">
                        <svg id="sunIcon" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                        <svg id="moonIcon" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                            </path>
                        </svg>
                    </button>
                </nav>
                <button id="mobileMenuToggle"
                    class="md:hidden rounded-lg p-2 text-background-dark dark:text-background-light">
                    <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
                        <line x1="4" x2="20" y1="12" y2="12"></line>
                        <line x1="4" x2="20" y1="6" y2="6"></line>
                        <line x1="4" x2="20" y1="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobileMenu"
                class="hidden md:hidden bg-background-light dark:bg-background-dark border-t border-background-dark/10 dark:border-background-light/10">
                <div class="container mx-auto px-4 py-4 space-y-4">
                    <a class="block text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">Home</a>
                    <a class="block text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">About</a>
                    <a class="block text-sm font-medium text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">Contact</a>
                    <a href="login_page.html">
                        <button
                            class="w-full rounded-lg h-10 px-5 bg-primary text-sm font-bold text-white transition-opacity hover:opacity-90">
                            Log In
                        </button>
                    </a>
                    <button id="darkModeToggleMobile"
                        class="w-full rounded-lg p-2 text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors"
                        aria-label="Toggle dark mode">
                        <svg id="sunIconMobile" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                        <svg id="moonIconMobile" class="h-5 w-5 hidden" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-grow">
            <section class="relative flex min-h-[60vh] items-center justify-center bg-cover bg-center py-20 md:py-32"
                style='background-image: linear-gradient(rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCvJxQPJI0x72fa9980y4WmOIVB09CnSObsqitUWKqc-69tHFhlfS8TSIVb2BdFJ4-hmZgdeNgRqKh9kf6ez_NRxKgazG63zyLpbGRSldMI5UBHlPvOojJ2v45OVXIgIGYCbmFKPuZ3H86uhrHeMKPDVQR-auZ-Jb-HNoXIqtdBBOkGvWnwgYZ-yddmjp4cwdj_sQuXcuAt4Oi4rMzdp41osAZweS7-tIO_l35OR1zhQpDxq3DDRyLUGbTcOS3bpvQWq3eDd50SYhc");'>
                <div class="container mx-auto px-4 text-center text-white">
                    <h1 class="text-4xl font-extrabold tracking-tight md:text-5xl lg:text-6xl">
                        Welcome to the School Management System
                    </h1>
                    <p class="mt-4 max-w-3xl mx-auto text-base md:text-lg lg:text-xl text-white/90">
                        Streamline your school's operations with our comprehensive management platform. Manage students,
                        courses, and administrative tasks efficiently.
                    </p>
                    <div class="mt-8 flex justify-center">
                        <a href="login">
                            <button
                                class="rounded-lg h-12 px-6 bg-primary text-base font-bold text-white transition-opacity hover:opacity-90">
                                Log In
                            </button>
                        </a>
                    </div>
                </div>
            </section>
            <section class="py-20 sm:py-24 bg-white dark:bg-background-dark">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center">
                        <h2
                            class="text-3xl font-bold tracking-tight text-background-dark dark:text-background-light sm:text-4xl">
                            Key Features</h2>
                        <p class="mt-4 text-lg text-background-dark/70 dark:text-background-light/70">Our system offers
                            a range of features to help you manage your school effectively.</p>
                    </div>
                    <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                        <div
                            class="flex flex-col gap-4 rounded-xl border border-background-dark/10 dark:border-background-light/10 bg-background-light overflow-hidden shadow-sm transition-all hover:shadow-lg dark:bg-background-dark group">
                            <div class="relative h-48 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&auto=format&fit=crop&q=80"
                                    alt="Students in classroom"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-background-dark/60 to-transparent">
                                </div>
                            </div>
                            <div class="p-6">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary mb-4">
                                    <svg fill="currentColor" height="28" viewBox="0 0 256 256" width="28"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M117.25,157.92a60,60,0,1,0-66.5,0A95.83,95.83,0,0,0,3.53,195.63a8,8,0,1,0,13.4,8.74,80,80,0,0,1,134.14,0,8,8,0,0,0,13.4-8.74A95.83,95.83,0,0,0,117.25,157.92ZM40,108a44,44,0,1,1,44,44A44.05,44.05,0,0,1,40,108Zm210.14,98.7a8,8,0,0,1-11.07-2.33A79.83,79.83,0,0,0,172,168a8,8,0,0,1,0-16,44,44,0,1,0-16.34-84.87,8,8,0,1,1-5.94-14.85,60,60,0,0,1,55.53,105.64,95.83,95.83,0,0,1,47.22,37.71A8,8,0,0,1,250.14,206.7Z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-background-dark dark:text-background-light">
                                    Student Management</h3>
                                <p class="text-background-dark/70 dark:text-background-light/70">Manage student records,
                                    attendance, and performance with comprehensive tracking tools.</p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col gap-4 rounded-xl border border-background-dark/10 dark:border-background-light/10 bg-background-light overflow-hidden shadow-sm transition-all hover:shadow-lg dark:bg-background-dark group">
                            <div class="relative h-48 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=800&auto=format&fit=crop"
                                    alt="Books and learning materials"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-background-dark/60 to-transparent">
                                </div>
                            </div>
                            <div class="p-6">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary mb-4">
                                    <svg fill="currentColor" height="28" viewBox="0 0 256 256" width="28"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M224,48H160a40,40,0,0,0-32,16A40,40,0,0,0,96,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H96a24,24,0,0,1,24,24,8,8,0,0,0,16,0,24,24,0,0,1,24-24h64a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM96,192H32V64H96a24,24,0,0,1,24,24V200A39.81,39.81,0,0,0,96,192Zm128,0H160a39.81,39.81,0,0,0-24,8V88a24,24,0,0,1,24-24h64Z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-background-dark dark:text-background-light">Course
                                    Management</h3>
                                <p class="text-background-dark/70 dark:text-background-light/70">Create and manage
                                    courses, assign instructors, and track academic progress seamlessly.</p>
                            </div>
                        </div>
                        <div
                            class="flex flex-col gap-4 rounded-xl border border-background-dark/10 dark:border-background-light/10 bg-background-light overflow-hidden shadow-sm transition-all hover:shadow-lg dark:bg-background-dark group">
                            <div class="relative h-48 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?w=800&auto=format&fit=crop"
                                    alt="Calendar and planning"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-background-dark/60 to-transparent">
                                </div>
                            </div>
                            <div class="p-6">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary mb-4">
                                    <svg fill="currentColor" height="28" viewBox="0 0 256 256" width="28"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Zm-96-88v64a8,8,0,0,1-16,0V132.94l-4.42,2.22a8,8,0,0,1-7.16-14.32l16-8A8,8,0,0,1,112,120Zm59.16,30.45L152,176h16a8,8,0,0,1,0,16H136a8,8,0,0,1-6.4-12.8l28.78-38.37A8,8,0,1,0,145.07,132a8,8,0,1,1-13.85-8A24,24,0,0,1,176,136,23.76,23.76,0,0,1,171.16,150.45Z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-background-dark dark:text-background-light">
                                    Scheduling</h3>
                                <p class="text-background-dark/70 dark:text-background-light/70">Schedule classes,
                                    events, and meetings with our intuitive calendar system.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section
                class="bg-gradient-to-br from-[#f5ede3] to-[#e8dcc8] dark:from-background-dark/30 dark:to-background-dark py-20 sm:py-24">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2
                        class="text-3xl font-bold tracking-tight text-background-dark dark:text-background-light sm:text-4xl">
                        Ready to Get Started?</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-lg text-background-dark/70 dark:text-background-light/70">
                        Log in to access the full features of the School Management System.
                    </p>
                    <div class="mt-8">
                        <a href="login">
                            <button
                                class="rounded-lg h-12 px-6 bg-primary text-base font-bold text-white transition-opacity hover:opacity-90">
                                Get Started
                            </button>
                        </a>
                    </div>
                </div>
            </section>
        </main>
        <footer
            class="border-t border-background-dark/10 dark:border-background-light/10 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-background-dark dark:to-background-dark/50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <!-- Company Info -->
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center gap-3 mb-4">
                            <svg class="h-8 w-8 text-primary" fill="none" viewBox="0 0 48 48"
                                xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd"
                                    d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z"
                                    fill="currentColor" fill-rule="evenodd"></path>
                            </svg>
                            <h2 class="text-lg font-bold text-background-dark dark:text-background-light">School
                                Management System</h2>
                        </div>
                        <p class="text-sm text-background-dark/70 dark:text-background-light/70 mb-6 max-w-md">
                            Empowering educational institutions with comprehensive management solutions. Streamline
                            operations, enhance communication, and improve student outcomes.
                        </p>
                        <div class="flex gap-4">
                            <a href="#"
                                class="h-10 w-10 flex items-center justify-center rounded-lg bg-background-dark/10 dark:bg-background-light/10 text-background-dark dark:text-background-light hover:bg-primary hover:text-white transition-all">
                                <svg fill="currentColor" height="20" width="20" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="h-10 w-10 flex items-center justify-center rounded-lg bg-background-dark/10 dark:bg-background-light/10 text-background-dark dark:text-background-light hover:bg-primary hover:text-white transition-all">
                                <svg fill="currentColor" height="20" width="20" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="h-10 w-10 flex items-center justify-center rounded-lg bg-background-dark/10 dark:bg-background-light/10 text-background-dark dark:text-background-light hover:bg-primary hover:text-white transition-all">
                                <svg fill="currentColor" height="20" width="20" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="h-10 w-10 flex items-center justify-center rounded-lg bg-background-dark/10 dark:bg-background-light/10 text-background-dark dark:text-background-light hover:bg-primary hover:text-white transition-all">
                                <svg fill="currentColor" height="20" width="20" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3
                            class="text-sm font-semibold text-background-dark dark:text-background-light uppercase tracking-wider mb-4">
                            Quick Links</h3>
                        <ul class="space-y-3">
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Home</a>
                            </li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">About
                                    Us</a></li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Features</a>
                            </li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Pricing</a>
                            </li>
                            <li><a href="login_page.html"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Login</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Support -->
                    <div>
                        <h3
                            class="text-sm font-semibold text-background-dark dark:text-background-light uppercase tracking-wider mb-4">
                            Support</h3>
                        <ul class="space-y-3">
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Help
                                    Center</a></li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Documentation</a>
                            </li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Contact
                                    Us</a></li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Privacy
                                    Policy</a></li>
                            <li><a href="#"
                                    class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Terms
                                    of Service</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="pt-8 border-t border-background-dark/10 dark:border-background-light/10">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <p class="text-sm text-background-dark/70 dark:text-background-light/70">© 2024 School
                            Management System. All rights reserved.</p>
                        <div class="flex gap-6">
                            <a href="#"
                                class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Privacy</a>
                            <a href="#"
                                class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Terms</a>
                            <a href="#"
                                class="text-sm text-background-dark/70 dark:text-background-light/70 hover:text-primary dark:hover:text-primary transition-colors">Cookies</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

</body>

</html>