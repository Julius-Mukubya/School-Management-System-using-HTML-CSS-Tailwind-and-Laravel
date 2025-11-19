<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired - Uganda Martyrs High School Kiboga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-brand { background-color: #be9a6c; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full text-center">
            <div class="mb-8">
                <img src="{{ asset('images/logo.png') }}" alt="School Logo" class="h-24 w-auto mx-auto mb-6">
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="mb-6">
                    <span class="material-symbols-outlined text-6xl text-[#be9a6c]">schedule</span>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Session Expired</h1>
                <p class="text-gray-600 mb-6">
                    Your session has expired for security reasons. Please log in again to continue.
                </p>
                
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg transition">
                    <span class="material-symbols-outlined text-sm">login</span>
                    Back to Login
                </a>
            </div>
            
            <p class="text-sm text-gray-500 mt-6">
                Uganda Martyrs High School Kiboga
            </p>
        </div>
    </div>
</body>
</html>
