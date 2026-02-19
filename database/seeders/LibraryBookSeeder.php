<?php

namespace Database\Seeders;

use App\Models\LibraryBook;
use Illuminate\Database\Seeder;

class LibraryBookSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding library books...');

        $books = [
            ['title' => 'Things Fall Apart', 'author' => 'Chinua Achebe', 'category' => 'Literature', 'isbn' => '978-0385474542'],
            ['title' => 'Half of a Yellow Sun', 'author' => 'Chimamanda Adichie', 'category' => 'Literature', 'isbn' => '978-1400044160'],
            ['title' => 'Purple Hibiscus', 'author' => 'Chimamanda Adichie', 'category' => 'Literature', 'isbn' => '978-1616202415'],
            ['title' => 'The Lion and the Jewel', 'author' => 'Wole Soyinka', 'category' => 'Drama', 'isbn' => '978-0199110834'],
            ['title' => 'New General Mathematics', 'author' => 'M.F. Macrae', 'category' => 'Mathematics', 'isbn' => '978-0582058545'],
            ['title' => 'Comprehensive Physics', 'author' => 'O. Ababio', 'category' => 'Science', 'isbn' => '978-9781234567'],
            ['title' => 'New School Chemistry', 'author' => 'O. Y. Ababio', 'category' => 'Science', 'isbn' => '978-9782345678'],
            ['title' => 'Essential Biology', 'author' => 'M. B. V. Roberts', 'category' => 'Science', 'isbn' => '978-0174480167'],
            ['title' => 'Oxford English Dictionary', 'author' => 'Oxford Press', 'category' => 'Reference', 'isbn' => '978-0199571123'],
            ['title' => 'Effective English', 'author' => 'P. O. Ogunsanwo', 'category' => 'English', 'isbn' => '978-9783456789'],
            ['title' => 'Computer Studies for Schools', 'author' => 'J. K. Ogunleye', 'category' => 'Technology', 'isbn' => '978-9784567890'],
            ['title' => 'Nigerian History', 'author' => 'A. E. Afigbo', 'category' => 'History', 'isbn' => '978-9785678901'],
        ];

        foreach ($books as $book) {
            $quantity = rand(3, 15);
            LibraryBook::create([
                'title' => $book['title'],
                'author' => $book['author'],
                'isbn' => $book['isbn'],
                'category' => $book['category'],
                'quantity' => $quantity,
                'available' => rand(1, $quantity),
            ]);
        }

        $this->command->info('✓ Created ' . count($books) . ' library books');
    }
}
