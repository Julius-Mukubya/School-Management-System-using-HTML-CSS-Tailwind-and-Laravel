@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Library Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage books and track issues</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            @can('library.issue')
            <a href="{{ route('library.issues') }}" 
               class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">library_books</span>
                Book Issues
            </a>
            @endcan
            @can('library.create')
            <a href="{{ route('library.create') }}" 
               class="px-4 py-2 bg-[#3b9b9b] hover:bg-[#2d7a7a] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">add</span>
                Add Book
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

    <!-- Search and Filter -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('library.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search by title, author, or ISBN"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                <select name="category" 
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-gray-100">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3 flex justify-end gap-2">
                <a href="{{ route('library.index') }}" 
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    Clear
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">search</span>
                    Search
                </button>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Title</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Author</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">ISBN</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Category</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Available</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($books as $index => $book)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ ($books->currentPage() - 1) * $books->perPage() + $index + 1 }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $book->title }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $book->author }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $book->isbn ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-[#e8dcc8] text-[#8e7044] dark:bg-[#7a5f3a]/30 dark:text-[#c9a87e]">
                                {{ $book->category }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900 dark:text-gray-100">
                            {{ $book->quantity }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $book->available > 0 ? 'bg-[#cce9e9] text-[#256565] dark:bg-[#1f5555]/30 dark:text-[#66b3b3]' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                                {{ $book->available }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('library.show', $book) }}" 
                                   class="text-[#be9a6c] hover:text-[#8e7044] dark:text-[#be9a6c]" 
                                   title="View">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                @can('library.edit')
                                <a href="{{ route('library.edit', $book) }}" 
                                   class="text-[#3b9b9b] hover:text-[#256565] dark:text-[#66b3b3]" 
                                   title="Edit">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                                @endcan
                                @can('library.delete')
                                <form action="{{ route('library.destroy', $book) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this book?');">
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
                        <td colspan="8" class="px-4 py-12 text-center">
                            <span class="material-symbols-outlined text-6xl text-gray-400 mb-4 block">menu_book</span>
                            <p class="text-gray-500 dark:text-gray-400 mb-2">No books found</p>
                            <p class="text-sm text-gray-400 dark:text-gray-500">Start by adding books to the library</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
