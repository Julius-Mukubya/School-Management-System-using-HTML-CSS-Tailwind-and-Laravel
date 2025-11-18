@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Teachers Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage all teacher records</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('teachers.export', request()->query()) }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">download</span>
                Export CSV
            </a>
            @can('teachers.create')
            <a href="{{ route('teachers.create') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                Add Teacher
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
        <form method="GET" action="{{ route('teachers.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search teachers..." 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                </select>
            </div>

            <!-- Specialization Filter -->
            <div>
                <input type="text" 
                       name="specialization" 
                       value="{{ request('specialization') }}"
                       placeholder="Filter by specialization..." 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>

            <!-- Actions -->
            <div class="flex gap-2">
                <button type="submit" 
                        class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Search
                </button>
                <a href="{{ route('teachers.index') }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Teachers</p>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $teachers->total() }}</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Active</p>
            <h3 class="text-2xl font-bold text-[#3b9b9b] mt-1">
                {{ \App\Models\Teacher::where('status', 'active')->count() }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Inactive</p>
            <h3 class="text-2xl font-bold text-red-600 mt-1">
                {{ \App\Models\Teacher::where('status', 'inactive')->count() }}
            </h3>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Retired</p>
            <h3 class="text-2xl font-bold text-[#be9a6c] mt-1">
                {{ \App\Models\Teacher::where('status', 'retired')->count() }}
            </h3>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            <input type="checkbox" id="select-all" class="rounded">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Employee ID
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Teacher Name
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Qualification
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Specialization
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            Phone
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
                    @forelse($teachers as $teacher)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}" class="teacher-checkbox rounded">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $teacher->employee_id }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#cce9e9] dark:bg-green-900 flex items-center justify-center">
                                    <span class="text-[#3b9b9b] dark:text-[#66b3b3] font-semibold">
                                        {{ substr($teacher->first_name, 0, 1) }}{{ substr($teacher->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $teacher->first_name }} {{ $teacher->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Hired: {{ $teacher->hire_date->format('M Y') }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $teacher->qualification }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $teacher->specialization ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $teacher->phone }}
                        </td>
                        <td class="px-4 py-3">
                            @if($teacher->status == 'active')
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">
                                    Active
                                </span>
                            @elseif($teacher->status == 'inactive')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                    Inactive
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                    {{ ucfirst($teacher->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('teachers.show', $teacher) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" title="View">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                @can('teachers.edit')
                                <a href="{{ route('teachers.edit', $teacher) }}" 
                                   class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400" title="Edit">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                                @endcan
                                @can('teachers.delete')
                                <form action="{{ route('teachers.destroy', $teacher) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this teacher?')">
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
                            No teachers found. <a href="{{ route('teachers.create') }}" class="text-[#be9a6c] hover:underline">Add your first teacher</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $teachers->links() }}
        </div>
    </div>

    <!-- Bulk Actions -->
    <div id="bulk-actions" class="hidden fixed bottom-4 right-4 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border border-gray-200 dark:border-gray-700">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
            <span id="selected-count">0</span> teacher(s) selected
        </p>
        <form action="{{ route('teachers.bulk-action') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="hidden" name="teacher_ids" id="bulk-teacher-ids">
            <button type="submit" name="action" value="activate" 
                    class="px-3 py-1 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded text-sm">
                Activate
            </button>
            <button type="submit" name="action" value="deactivate" 
                    class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white rounded text-sm">
                Deactivate
            </button>
            <button type="submit" name="action" value="delete" 
                    onclick="return confirm('Are you sure you want to delete selected teachers?')"
                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm">
                Delete
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Select all checkbox
    document.getElementById('select-all')?.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.teacher-checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        updateBulkActions();
    });

    // Individual checkboxes
    document.querySelectorAll('.teacher-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.teacher-checkbox:checked');
        const bulkActions = document.getElementById('bulk-actions');
        const selectedCount = document.getElementById('selected-count');
        const bulkTeacherIds = document.getElementById('bulk-teacher-ids');

        if (checkedBoxes.length > 0) {
            bulkActions.classList.remove('hidden');
            selectedCount.textContent = checkedBoxes.length;
            
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            bulkTeacherIds.value = JSON.stringify(ids);
        } else {
            bulkActions.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection