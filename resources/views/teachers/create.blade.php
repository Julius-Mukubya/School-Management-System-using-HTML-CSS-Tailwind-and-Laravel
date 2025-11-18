@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Add New Teacher</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Fill in teacher details</p>
        </div>
        <a href="{{ route('teachers.index') }}" 
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
            Back to List
        </a>
    </div>

    <form action="{{ route('teachers.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Personal Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Personal Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Employee ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Employee ID <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('employee_id') border-red-500 @enderror" required>
                    @error('employee_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- First Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('first_name') border-red-500 @enderror" required>
                    @error('first_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('last_name') border-red-500 @enderror" required>
                    @error('last_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Date of Birth <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('date_of_birth') border-red-500 @enderror" required>
                    @error('date_of_birth')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Phone <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="+256-700-000000"
                           class="w-full px-3 py-2 border rounded-lg @error('phone') border-red-500 @enderror" required>
                    @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                    <textarea name="address" rows="3"
                              class="w-full px-3 py-2 border rounded-lg @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                    @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Professional Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Qualification -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Qualification <span class="text-red-500">*</span>
                    </label>
                    <select name="qualification" 
                            class="w-full px-3 py-2 border rounded-lg @error('qualification') border-red-500 @enderror" required>
                        <option value="">Select Qualification</option>
                        <option value="Certificate" {{ old('qualification') == 'Certificate' ? 'selected' : '' }}>Certificate</option>
                        <option value="Diploma" {{ old('qualification') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                        <option value="Bachelor's Degree" {{ old('qualification') == "Bachelor's Degree" ? 'selected' : '' }}>Bachelor's Degree</option>
                        <option value="Master's Degree" {{ old('qualification') == "Master's Degree" ? 'selected' : '' }}>Master's Degree</option>
                        <option value="PhD" {{ old('qualification') == 'PhD' ? 'selected' : '' }}>PhD</option>
                    </select>
                    @error('qualification')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Specialization -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Specialization
                    </label>
                    <input type="text" name="specialization" value="{{ old('specialization') }}"
                           placeholder="e.g., Mathematics, Science, English"
                           class="w-full px-3 py-2 border rounded-lg @error('specialization') border-red-500 @enderror">
                    @error('specialization')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hire Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Hire Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="hire_date" value="{{ old('hire_date', date('Y-m-d')) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('hire_date') border-red-500 @enderror" required>
                    @error('hire_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- User Account (Optional) -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">User Account (Optional)</h3>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="create_account" id="create_account" value="1" 
                           {{ old('create_account') ? 'checked' : '' }} class="rounded">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Create login account</span>
                </label>
            </div>

            <div id="account_fields" class="grid grid-cols-1 md:grid-cols-2 gap-4" style="display: none;">
                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('username') border-red-500 @enderror">
                    @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full px-3 py-2 border rounded-lg @error('email') border-red-500 @enderror">
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                    <input type="password" name="password"
                           class="w-full px-3 py-2 border rounded-lg @error('password') border-red-500 @enderror">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to use default: password123</p>
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-4">
            <button type="submit" 
                    class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg">
                Save Teacher
            </button>
            <a href="{{ route('teachers.index') }}" 
               class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Toggle account fields
    const createAccountCheckbox = document.getElementById('create_account');
    const accountFields = document.getElementById('account_fields');
    
    createAccountCheckbox.addEventListener('change', function() {
        accountFields.style.display = this.checked ? 'grid' : 'none';
    });

    // Show account fields if checkbox is checked on page load
    if (createAccountCheckbox.checked) {
        accountFields.style.display = 'grid';
    }
</script>
@endpush
@endsection