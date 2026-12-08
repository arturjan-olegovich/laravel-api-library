<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // Получение списка жанров
    public function index()
    {
        return response()->json(Genre::with('books')->get());
    }

    // Создание жанра
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
            'description' => 'nullable|string',
            'book_ids' => 'sometimes|array',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        $genre = Genre::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $genre->books()->sync($validated['book_ids'] ?? []);

        return response()->json($genre->load('books'), 201);
    }

    // Получение одного жанра
    public function show(string $id)
    {
        return response()->json(
            Genre::with('books')->findOrFail($id)
        );
    }

    // Обновление жанра
    public function update(Request $request, string $id)
    {
        $genre = Genre::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:genres,name,' . $genre->id,
            'description' => 'nullable|string',
            'book_ids' => 'sometimes|array',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        $genre->update(collect($validated)->only([
            'name', 'description'
        ])->all());

        if (array_key_exists('book_ids', $validated)) {
            $genre->books()->sync($validated['book_ids']);
        }

        return response()->json($genre->load('books'));
    }

    // Удаление жанра
    public function destroy(string $id)
    {
        $genre = Genre::findOrFail($id);
        $genre->delete();

        return response()->json([
            'message' => 'Жанр успешно удалён'
        ]);
    }
}
