@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit Student</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update student information</p>
        </div>
        <a href="{{ route('students.show', $student) }}" 
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
            Cancel
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Personal Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Personal Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Admission Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Admission Number <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="admission_number" 
                           value="{{ old('admission_number', $student->admission_number) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('admission_number') border-red-500 @enderror"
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
                           value="{{ old('first_name', $student->first_name) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('first_name') border-red-500 @enderror"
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
                           value="{{ old('last_name', $student->last_name) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('last_name') border-red-500 @enderror"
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
                           value="{{ old('date_of_birth', $student->date_of_birth->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('date_of_birth') border-red-500 @enderror"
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
                    <select name="gender" class="w-full px-3 py-2 border rounded-lg @error('gender') border-red-500 @enderror" required>
                        <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parent Contact -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Parent Contact <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="parent_contact" 
                           value="{{ old('parent_contact', $student->parent_contact) }}"
                           class="w-full px-3 py-2 border rounded-lg @error('parent_contact') border-red-500 @enderror"
                           required>
                    @error('parent_contact')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" class="w-full px-3 py-2 border rounded-lg @error('status') border-red-500 @enderror" required>
                        <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="graduated" {{ old('status', $student->status) == 'graduated' ? 'selected' : '' }}>Graduated</option>
                        <option value="transferred" {{ old('status', $student->status) == 'transferred' ? 'selected' : '' }}>Transferred</option>
                    </select>
                    @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                    <textarea name="address" 
                              rows="3"
                              class="w-full px-3 py-2 border rounded-lg @error('address') border-red-500 @enderror">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Academic Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Class -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Class <span class="text-red-500">*</span>
                    </label>
                    <select name="class_id" 
                            id="class_id"
                            class="w-full px-3 py-2 border rounded-lg @error('class_id') border-red-500 @enderror"
                            required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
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
                            class="w-full px-3 py-2 border rounded-lg @error('section_id') border-red-500 @enderror"
                            required>
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" 
                                    data-class="{{ $section->class_id }}"
                                    {{ old('section_id', $student->section_id) == $section->id ? 'selected' : '' }}>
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

        <!-- Submit Buttons -->
        <div class="flex items-center gap-4">
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                Update Student
            </button>
            <a href="{{ route('students.show', $student) }}" 
               class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Filter sections by class (same as create)
    document.getElementById('class_id').addEventListener('change', function() {
        const classId = this.value;
        const sectionSelect = document.getElementById('section_id');
        const sections = sectionSelect.querySelectorAll('option');
        
        sectionSelect.value = '';
        
        sections.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block';
            } else if (option.dataset.class == classId) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
    });

    // Trigger on page load
    document.getElementById('class_id').dispatchEvent(new Event('change'));
</script>
@endpush
@endsection