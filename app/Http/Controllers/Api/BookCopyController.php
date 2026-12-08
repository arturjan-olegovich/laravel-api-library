<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookCopy;
use Illuminate\Http\Request;

class BookCopyController extends Controller
{
    // Получение списка экземпляров
    public function index()
    {
        return response()->json(BookCopy::with('book')->get());
    }

    // Создание экземпляра
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|integer|exists:books,id',
            'inventory_number' => 'required|string|max:100|unique:book_copies,inventory_number',
            'condition' => 'required|string|max:100',
            'status' => 'required|string|max:100',
        ]);

        $copy = BookCopy::create($validated);

        return response()->json($copy->load('book'), 201);
    }

    // Получение одного экземпляра
    public function show(string $id)
    {
        return response()->json(
            BookCopy::with('book')->findOrFail($id)
        );
    }

    // Обновление экземпляра
    public function update(Request $request, string $id)
    {
        $copy = BookCopy::findOrFail($id);

        $validated = $request->validate([
            'book_id' => 'sometimes|required|integer|exists:books,id',
            'inventory_number' => 'sometimes|required|string|max:100|unique:book_copies,inventory_number,' . $copy->id,
            'condition' => 'sometimes|required|string|max:100',
            'status' => 'sometimes|required|string|max:100',
        ]);

        $copy->update($validated);

        return response()->json($copy->load('book'));
    }

    // Удаление экземпляра
    public function destroy(string $id)
    {
        $copy = BookCopy::findOrFail($id);
        $copy->delete();

        return response()->json([
            'message' => 'Экземпляр книги успешно удалён'
        ]);
    }
}
