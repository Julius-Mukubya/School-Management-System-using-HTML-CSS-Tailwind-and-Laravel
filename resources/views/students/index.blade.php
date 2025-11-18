@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Students Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage all student records</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('students.export', request()->query()) }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                Export CSV
            </a>
            @can('students.create')
            <a href="{{ route('students.create') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                Add Student
            </a>
            @endcan
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
        <p class="text-red-700 dark:text-red-300">{{ session('error') }}</p>
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('students.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search students..." 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Class Filter -->
            <div>
                <select name="class_id" 
                        id="filter_class_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Stream Filter -->
            <div>
                <select name="section_id" 
                        id="filter_section_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Streams</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" 
                                data-class-id="{{ $section->class_id }}"
                                {{ request('section_id') == $section->id ? 'selected' : '' }}>
                            {{ $section->section_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="transferred" {{ request('status') == 'transferred' ? 'selected' : '' }}>Transferred</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <button type="submit" 
                        class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Search
                </button>
                <a href="{{ route('students.index') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $students->total() }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Active</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b] mt-1">
                {{ \App\Models\Student::where('status', 'active')->count() }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Inactive</p>
            <h3 class="text-2xl font-bold text-red-600 mt-1">
                {{ \App\Models\Student::where('status', 'inactive')->count() }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Graduated</p>
            <h3 class="text-2xl font-bold text-[#be9a6c] mt-1">
                {{ \App\Models\Student::where('status', 'graduated')->count() }}
            </h3>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            <input type="checkbox" id="select-all" class="rounded">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Admission No.
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Student Name
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Class
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Stream
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Gender
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Status
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($students as $student)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-checkbox rounded">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->admission_number }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#e8dcc8] dark:bg-[#7a5f3a] flex items-center justify-center">
                                    <span class="text-[#be9a6c] dark:text-[#c9a87e] font-semibold">
                                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $student->first_name }} {{ $student->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $student->parent_contact }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->class->class_name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $student->section->section_name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ ucfirst($student->gender) }}
                        </td>
                        <td class="px-4 py-3">
                            @if($student->status == 'active')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                    Active
                                </span>
                            @elseif($student->status == 'inactive')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                    Inactive
                                </span>
                            @elseif($student->status == 'graduated')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                    Graduated
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                    {{ ucfirst($student->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('students.show', $student) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" title="View">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                @can('students.edit')
                                <a href="{{ route('students.edit', $student) }}" 
                                   class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400" title="Edit">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                                @endcan
                                @can('students.delete')
                                <form action="{{ route('students.destroy', $student) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 dark:text-red-400" 
                                            title="Delete">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            No students found. <a href="{{ route('students.create') }}" class="text-[#be9a6c] hover:underline">Add your first student</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $students->links() }}
        </div>
    </div>

    <!-- Bulk Actions (if any students selected) -->
    <div id="bulk-actions" class="hidden fixed bottom-4 right-4 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border border-gray-200 dark:border-gray-700">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
            <span id="selected-count">0</span> student(s) selected
        </p>
        <form action="{{ route('students.bulk-action') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="hidden" name="student_ids" id="bulk-student-ids">
            <button type="submit" name="action" value="activate" 
                    class="px-3 py-1 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded text-sm">
                Activate
            </button>
            <button type="submit" name="action" value="deactivate" 
                    class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white rounded text-sm">
                Deactivate
            </button>
            <button type="submit" name="action" value="delete" 
                    onclick="return confirm('Are you sure you want to delete selected students?')"
                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                Delete
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Filter Streams by selected class
    function filterSections() {
        const classId = document.getElementById('filter_class_id').value;
        const sectionSelect = document.getElementById('filter_section_id');
        const Streams = sectionSelect.querySelectorAll('option');
        
        Streams.forEach(option => {
            if (option.value === '') {
                // Always show "All Streams" option
                option.style.display = 'block';
            } else if (!classId) {
                // If no class selected, show all Streams
                option.style.display = 'block';
            } else if (option.dataset.classId == classId) {
                // Show Streams that match selected class
                option.style.display = 'block';
            } else {
                // Hide Streams that don't match
                option.style.display = 'none';
            }
        });
        
        // If current selected Stream is now hidden, reset to "All Streams"
        const currentOption = sectionSelect.options[sectionSelect.selectedIndex];
        if (currentOption && currentOption.style.display === 'none') {
            sectionSelect.value = '';
        }
    }

    // Attach event listener
    document.getElementById('filter_class_id')?.addEventListener('change', filterSections);

    // Run on page load to filter Streams based on selected class (if any)
    document.addEventListener('DOMContentLoaded', function() {
        const classId = document.getElementById('filter_class_id')?.value;
        if (classId) {
            filterSections();
        }
    });

    // Select all checkbox
    document.getElementById('select-all')?.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        updateBulkActions();
    });

    // Individual checkboxes
    document.querySelectorAll('.student-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
        const bulkActions = document.getElementById('bulk-actions');
        const selectedCount = document.getElementById('selected-count');
        const bulkStudentIds = document.getElementById('bulk-student-ids');

        if (checkedBoxes.length > 0) {
            bulkActions.classList.remove('hidden');
            selectedCount.textContent = checkedBoxes.length;
            
            // Collect IDs
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            bulkStudentIds.value = JSON.stringify(ids);
        } else {
            bulkActions.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection