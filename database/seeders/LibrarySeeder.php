<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Author;
use App\Models\Genre;
use App\Models\Book;
use App\Models\Reader;
use App\Models\BookCopy;
use App\Models\Loan;

class LibrarySeeder extends Seeder
{
    public function run(): void {
        // ----<> авторы <>----
        $tolstoy = Author::firstOrCreate([
            'full_name' => 'Лев Толстой',
            'birth_date' => '1828-09-09',
            'country' => 'Россия',
        ]);

        $dostoevsky = Author::firstOrCreate([
            'full_name' => 'Фёдор Достоевский',
            'birth_date' => '1821-11-11',
            'country' => 'Россия',
        ]);

        $rowling = Author::firstOrCreate([
            'full_name' => 'Джоан Роулинг',
            'birth_date' => '1965-07-31',
            'country' => 'Великобритания',
        ]);

        // ----<> жанры <>----
        $novel = Genre::create([
            'name' => 'Роман',
            'description' => 'Художественное прозаическое произведение',
        ]);

        $fantasy = Genre::create([
            'name' => 'Фэнтези',
            'description' => 'Литературный жанр с элементами фантастики',
        ]);

        $classic = Genre::create([
            'name' => 'Классика',
            'description' => 'Классические произведения литературы',
        ]);

        // ----<> книги <>----
        $book1 = Book::create([
            'title' => 'Война и мир',
            'isbn' => '9785170901523',
            'year' => 1869,
            'publisher' => 'АСТ',
        ]);

        $book2 = Book::create([
            'title' => 'Преступление и наказание',
            'isbn' => '9785170901547',
            'year' => 1866,
            'publisher' => 'Эксмо',
        ]);

        $book3 = Book::create([
            'title' => 'Гарри Поттер и философский камень',
            'isbn' => '9785389077856',
            'year' => 1997,
            'publisher' => 'Махаон',
        ]);

        // ----<> связи книг с авторами и жанрами <>----
        $book1->authors()->attach($tolstoy->id);
        $book1->genres()->attach([$novel->id, $classic->id]);

        $book2->authors()->attach($dostoevsky->id);
        $book2->genres()->attach([$novel->id, $classic->id]);

        $book3->authors()->attach($rowling->id);
        $book3->genres()->attach([$fantasy->id, $novel->id]);

        // ----<> читатели <>----
        $reader1 = Reader::create([
            'full_name' => 'Иван Иванов',
            'phone' => '+79990001122',
            'email' => 'ivan@example.com',
            'registered_at' => '2026-01-10',
        ]);

        $reader2 = Reader::create([
            'full_name' => 'Анна Петрова',
            'phone' => '+79990003344',
            'email' => 'anna@example.com',
            'registered_at' => '2026-02-15',
        ]);

        // ----<> экземпляры книг <>----
        $copy1 = BookCopy::create([
            'book_id' => $book1->id,
            'inventory_number' => 'INV-001',
            'condition' => 'good',
            'status' => 'loaned',
        ]);

        BookCopy::create([
            'book_id' => $book1->id,
            'inventory_number' => 'INV-002',
            'condition' => 'excellent',
            'status' => 'available',
        ]);

        $copy3 = BookCopy::create([
            'book_id' => $book2->id,
            'inventory_number' => 'INV-003',
            'condition' => 'good',
            'status' => 'loaned',
        ]);

        BookCopy::create([
            'book_id' => $book3->id,
            'inventory_number' => 'INV-004',
            'condition' => 'excellent',
            'status' => 'available',
        ]);

        // ----<> выдачи книг <>----
        Loan::create([
            'reader_id' => $reader1->id,
            'book_copy_id' => $copy1->id,
            'issue_date' => '2026-03-01',
            'due_date' => '2026-03-15',
            'returned_at' => null,
        ]);

        Loan::create([
            'reader_id' => $reader2->id,
            'book_copy_id' => $copy3->id,
            'issue_date' => '2026-03-05',
            'due_date' => '2026-03-19',
            'returned_at' => null,
        ]);
    }
}
