@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Add New Student</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Fill in student details</p>
        </div>
        <a href="{{ route('students.index') }}" 
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to List
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Personal Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">person</span>
                Personal Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Admission Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Admission Number <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="admission_number" 
                           value="{{ old('admission_number') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('admission_number') border-red-500 @enderror"
                           required>
                    @error('admission_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- First Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        First Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="first_name" 
                           value="{{ old('first_name') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('first_name') border-red-500 @enderror"
                           required>
                    @error('first_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Last Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="last_name" 
                           value="{{ old('last_name') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('last_name') border-red-500 @enderror"
                           required>
                    @error('last_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Date of Birth <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="date_of_birth" 
                           value="{{ old('date_of_birth') }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('date_of_birth') border-red-500 @enderror"
                           required>
                    @error('date_of_birth')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Gender <span class="text-red-500">*</span>
                    </label>
                    <select name="gender" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('gender') border-red-500 @enderror"
                            required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parent Contact -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Parent/Guardian Contact <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="parent_contact" 
                           value="{{ old('parent_contact') }}"
                           placeholder="+256-700-000000"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('parent_contact') border-red-500 @enderror"
                           required>
                    @error('parent_contact')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Address
                    </label>
                    <textarea name="address" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                    @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">school</span>
                Academic Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Class -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Class <span class="text-red-500">*</span>
                    </label>
                    <select name="class_id" 
                            id="class_id"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('class_id') border-red-500 @enderror"
                            required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Section <span class="text-red-500">*</span>
                    </label>
                    <select name="section_id" 
                            id="section_id"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('section_id') border-red-500 @enderror"
                            required>
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" 
                                    data-class="{{ $section->class_id }}"
                                    {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->section_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('section_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- User Account (Optional) -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                    <span class="material-symbols-outlined">account_circle</span>
                    User Account (Optional)
                </h3>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" 
                           name="create_account" 
                           id="create_account"
                           value="1"
                           {{ old('create_account') ? 'checked' : '' }}
                           class="rounded">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Create login account</span>
                </label>
            </div>

            <div id="account_fields" class="grid grid-cols-1 md:grid-cols-2 gap-4" style="display: none;">
                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Username
                    </label>
                    <input type="text" 
                           name="username" 
                           value="{{ old('username') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('username') border-red-500 @enderror">
                    @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('email') border-red-500 @enderror">
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Password
                    </label>
                    <input type="password" 
                           name="password" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100 @error('password') border-red-500 @enderror">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to use default: password123</p>
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Confirm Password
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-4">
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">save</span>
                Save Student
            </button>
            <a href="{{ route('students.index') }}" 
               class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Filter sections by selected class
    document.getElementById('class_id').addEventListener('change', function() {
        const classId = this.value;
        const sectionSelect = document.getElementById('section_id');
        const sections = sectionSelect.querySelectorAll('option');
        
        // Reset section
        sectionSelect.value = '';
        
        // Show/hide sections based on class
        sections.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
            } else if (!classId) {
                // If no class selected, show all sections
                option.style.display = 'block';
            } else if (option.dataset.class == classId) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
    });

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

    // Trigger class change to filter sections on page load
    if (document.getElementById('class_id').value) {
        document.getElementById('class_id').dispatchEvent(new Event('change'));
    }
</script>
@endpush
@endsection