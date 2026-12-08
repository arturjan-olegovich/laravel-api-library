<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Получение списка книг
    public function index()
    {
        return response()->json(Book::with(['authors', 'genres', 'copies'])->get());
    }

    // Создание книги
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'year' => 'nullable|integer|min:0|max:2100',
            'publisher' => 'nullable|string|max:255',
            'author_ids' => 'sometimes|array',
            'author_ids.*' => 'integer|exists:authors,id',
            'genre_ids' => 'sometimes|array',
            'genre_ids.*' => 'integer|exists:genres,id',
        ]);

        $book = Book::create([
            'title' => $validated['title'],
            'isbn' => $validated['isbn'],
            'year' => $validated['year'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
        ]);

        $book->authors()->sync($validated['author_ids'] ?? []);
        $book->genres()->sync($validated['genre_ids'] ?? []);

        return response()->json($book->load(['authors', 'genres']), 201);
    }

    // Получение одной книги
    public function show(string $id)
    {
        $book = Book::with(['authors', 'genres', 'copies'])->findOrFail($id);

        return response()->json($book);
    }

    // Обновление книги
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'isbn' => 'sometimes|required|string|max:20|unique:books,isbn,' . $book->id,
            'year' => 'nullable|integer|min:0|max:2100',
            'publisher' => 'nullable|string|max:255',
            'author_ids' => 'sometimes|array',
            'author_ids.*' => 'integer|exists:authors,id',
            'genre_ids' => 'sometimes|array',
            'genre_ids.*' => 'integer|exists:genres,id',
        ]);

        $book->update(collect($validated)->only([
            'title', 'isbn', 'year', 'publisher'
        ])->all());

        if (array_key_exists('author_ids', $validated)) {
            $book->authors()->sync($validated['author_ids']);
        }

        if (array_key_exists('genre_ids', $validated)) {
            $book->genres()->sync($validated['genre_ids']);
        }

        return response()->json($book->load(['authors', 'genres']), 200);
    }

    // Удаление книги
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'message' => 'Книга успешно удалена'
        ]);
    }
}
