<?php

namespace Database\Seeders;

use App\Models\BookIssue;
use App\Models\LibraryBook;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookIssueSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding book issues...');

        $students = Student::all()->random(min(15, Student::count())); // 15 random students
        $books = LibraryBook::all();
        $librarian = User::whereHas('roles', function($q) {
            $q->where('role_id', 6); // Librarian role
        })->first();
        $count = 0;

        foreach ($students as $student) {
            // Each student borrows 1-2 books
            $booksCount = rand(1, 2);
            $borrowedBooks = $books->random($booksCount);

            foreach ($borrowedBooks as $book) {
                $issueDate = now()->subDays(rand(1, 30));
                $dueDate = $issueDate->copy()->addDays(14);
                $returned = rand(0, 1);

                BookIssue::create([
                    'book_id' => $book->id,
                    'student_id' => $student->id,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'return_date' => $returned ? $issueDate->copy()->addDays(rand(1, 20)) : null,
                    'status' => $returned ? 'returned' : 'issued',
                    'issued_by' => $librarian ? $librarian->id : 1,
                ]);
                $count++;
            }
        }

        $this->command->info("✓ Created {$count} book issue records");
    }
}
