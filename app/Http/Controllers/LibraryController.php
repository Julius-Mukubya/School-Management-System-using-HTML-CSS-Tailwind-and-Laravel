<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\BookIssue;
use App\Models\LibraryBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('library.view'), 403, 'You do not have permission to view library.');
        
        $query = LibraryBook::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books = $query->orderBy('title')->paginate(20);
        $categories = LibraryBook::distinct()->pluck('category')->filter();

        return view('library.index', compact('books', 'categories'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('library.create'), 403, 'You do not have permission to add books.');
        
        return view('library.create');
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('library.create'), 403, 'You do not have permission to add books.');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50|unique:library_books,isbn',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
        ]);

        $validated['available'] = $validated['quantity'];

        LibraryBook::create($validated);

        return redirect()->route('library.index')
            ->with('success', 'Book added successfully!');
    }

    public function show(LibraryBook $library)
    {
        $book = $library;
        $book->load(['bookIssues' => function($query) {
            $query->with('student')->orderBy('issue_date', 'desc');
        }]);

        return view('library.show', compact('book'));
    }

    public function edit(LibraryBook $library)
    {
        abort_if(!auth()->user()->can('library.edit'), 403, 'You do not have permission to edit books.');
        
        return view('library.edit', compact('library'));
    }

    public function update(Request $request, LibraryBook $library)
    {
        abort_if(!auth()->user()->can('library.edit'), 403, 'You do not have permission to edit books.');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50|unique:library_books,isbn,' . $library->id,
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
        ]);

        // Adjust available count if quantity changed
        $diff = $validated['quantity'] - $library->quantity;
        $validated['available'] = $library->available + $diff;

        $library->update($validated);

        return redirect()->route('library.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(LibraryBook $library)
    {
        abort_if(!auth()->user()->can('library.delete'), 403, 'You do not have permission to delete books.');
        
        if ($library->bookIssues()->where('status', 'issued')->count() > 0) {
            return back()->with('error', 'Cannot delete book with active issues!');
        }

        $library->delete();

        return redirect()->route('library.index')
            ->with('success', 'Book deleted successfully!');
    }

    public function issues(Request $request)
    {
        abort_if(!auth()->user()->can('library.issue'), 403, 'You do not have permission to manage book issues.');
        $query = BookIssue::with(['book', 'student']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        $issues = $query->orderBy('issue_date', 'desc')->paginate(20);

        return view('library.issues', compact('issues'));
    }

    public function issueForm()
    {
        abort_if(!auth()->user()->can('library.issue'), 403, 'You do not have permission to issue books.');
        
        $books = LibraryBook::where('available', '>', 0)->orderBy('title')->get();
        $students = Student::where('status', 'active')->orderBy('first_name')->get();

        return view('library.issue-form', compact('books', 'students'));
    }

    public function issueBook(Request $request)
    {
        abort_if(!auth()->user()->can('library.issue'), 403, 'You do not have permission to issue books.');
        $validated = $request->validate([
            'book_id' => 'required|exists:library_books,id',
            'student_id' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
        ]);

        DB::beginTransaction();

        try {
            $book = LibraryBook::findOrFail($validated['book_id']);

            if ($book->available <= 0) {
                return back()->with('error', 'Book is not available!');
            }

            BookIssue::create([
                'book_id' => $validated['book_id'],
                'student_id' => $validated['student_id'],
                'issue_date' => now(),
                'due_date' => $validated['due_date'],
                'return_date' => null,
                'status' => 'issued',
                'issued_by' => auth()->id(),
            ]);

            $book->decrement('available');

            DB::commit();

            return redirect()->route('library.issues')
                ->with('success', 'Book issued successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to issue book: ' . $e->getMessage());
        }
    }

    public function returnBook(BookIssue $issue)
    {
        abort_if(!auth()->user()->can('library.issue'), 403, 'You do not have permission to manage book returns.');
        
        DB::beginTransaction();

        try {
            $issue->update([
                'status' => 'returned',
                'return_date' => now()
            ]);
            $issue->book->increment('available');

            DB::commit();

            return back()->with('success', 'Book returned successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to return book: ' . $e->getMessage());
        }
    }
}
