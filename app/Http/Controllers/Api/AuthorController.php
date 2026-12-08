<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // Получение списка авторов
    public function index()
    {
        return response()->json(Author::with('books')->get());
    }

    // Создание автора
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'book_ids' => 'sometimes|array',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        $author = Author::create([
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'] ?? null,
            'country' => $validated['country'] ?? null,
        ]);

        $author->books()->sync($validated['book_ids'] ?? []);

        return response()->json($author->load('books'), 201);
    }

    // Получение одного автора
    public function show(string $id)
    {
        return response()->json(
            Author::with('books')->findOrFail($id)
        );
    }

    // Обновление автора
    public function update(Request $request, string $id)
    {
        $author = Author::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'birth_date' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'book_ids' => 'sometimes|array',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        $author->update(collect($validated)->only([
            'full_name', 'birth_date', 'country'
        ])->all());

        if (array_key_exists('book_ids', $validated)) {
            $author->books()->sync($validated['book_ids']);
        }

        return response()->json($author->load('books'));
    }

    // Удаление автора
    public function destroy(string $id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json([
            'message' => 'Автор успешно удалён'
        ]);
    }
}
