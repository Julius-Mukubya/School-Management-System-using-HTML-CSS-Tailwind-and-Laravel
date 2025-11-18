@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Book Issues</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Track issued and returned books</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('library.index') }}" 
               class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">menu_book</span>
                Books
            </a>
            <a href="{{ route('library.issue-form') }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                Issue Book
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Filter -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All</option>
                    <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Issued</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Student</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Admission No."
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Issues Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Issue Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Due Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Returned Date</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($issues as $issue)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $issue->book->title }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $issue->book->author }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $issue->student->first_name }} {{ $issue->student->last_name }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $issue->student->admission_number }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $issue->issue_date->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ $issue->due_date->format('M d, Y') }}
                            @if($issue->status == 'issued' && $issue->due_date->isPast())
                                <span class="text-red-600 text-xs">(Overdue)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                            {{ $issue->return_date ? $issue->return_date->format('M d, Y') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $issue->status == 'issued' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : 'bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]' }}">
                                {{ ucfirst($issue->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($issue->status == 'issued')
                            <form action="{{ route('library.return', $issue) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-[#3b9b9b] hover:text-[#256565] dark:text-[#66b3b3]" title="Mark as Returned">
                                    <span class="material-symbols-outlined text-sm">check_circle</span>
                                </button>
                            </form>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                            No book issues found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($issues->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $issues->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
