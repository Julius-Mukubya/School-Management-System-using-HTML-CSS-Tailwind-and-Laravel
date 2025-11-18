<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
            <p class="text-[#2d7a7a] dark:text-[#66b3b3] text-sm">{{ session('status') }}</p>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
            @foreach ($errors->all() as $error)
                <p class="text-red-700 dark:text-red-300 text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Email
            </label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">email</span>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-[#be9a6c] focus:border-[#be9a6c]"
                       placeholder="Enter your email"
                       required 
                       autofocus />
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('login') }}" 
               class="text-sm font-medium text-gray-600 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to login
            </a>
            
            <button type="submit"
                    class="flex justify-center items-center gap-2 py-2 px-6 border border-transparent text-sm font-medium rounded-lg text-white bg-[#be9a6c] hover:bg-[#a68558] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#be9a6c] transition-all">
                <span class="material-symbols-outlined text-sm">send</span>
                Email Reset Link
            </button>
        </div>
    </form>
</x-guest-layout>
