@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <a href="{{ route('library.index') }}" class="text-[#be9a6c] hover:text-[#a68558] flex items-center gap-1 mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Back to Library
        </a>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Book Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-6 text-white">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h2 class="text-2xl font-bold mb-2">{{ $book->title }}</h2>
                    <p class="text-purple-100">by {{ $book->author }}</p>
                </div>
                <div class="text-right">
                    @if($book->available > 0)
                        <span class="px-3 py-1 text-sm rounded-full bg-[#3b9b9b] text-white">Available</span>
                    @else
                        <span class="px-3 py-1 text-sm rounded-full bg-red-500 text-white">Out of Stock</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">ISBN</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->isbn }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Category</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->category }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Language</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->language }}</p>
                </div>

                @if($book->publisher)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Publisher</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->publisher }}</p>
                </div>
                @endif

                @if($book->publication_year)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Publication Year</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->publication_year }}</p>
                </div>
                @endif

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Copies</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $book->quantity }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Available Copies</p>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                        <span class="{{ $book->available > 0 ? 'text-[#3b9b9b] dark:text-[#66b3b3]' : 'text-red-600 dark:text-red-400' }}">
                            {{ $book->available }}
                        </span>
                    </p>
                </div>
            </div>

            @if($book->description)
            <div class="mb-6">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Description</p>
                <p class="text-gray-800 dark:text-gray-100">{{ $book->description }}</p>
            </div>
            @endif

            <div class="flex flex-wrap gap-3">
                @can('library.edit')
                <a href="{{ route('library.edit', $book) }}" 
                   class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Book
                </a>
                @endcan

                @can('library.issue')
                @if($book->available > 0)
                <a href="{{ route('library.issue-form') }}?book_id={{ $book->id }}" 
                   class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">library_add</span>
                    Issue Book
                </a>
                @endif
                @endcan

                @can('library.delete')
                <form action="{{ route('library.destroy', $book) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this book?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">delete</span>
                        Delete Book
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>

    <!-- Current Issues -->
    @if($book->bookIssues()->where('status', 'issued')->exists())
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Currently Issued To</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Issue Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($book->bookIssues()->where('status', 'issued')->with('student')->get() as $issue)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $issue->student->first_name }} {{ $issue->student->last_name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $issue->issue_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                            {{ $issue->due_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($issue->due_date->isPast())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">Overdue</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]">Active</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
