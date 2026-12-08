<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reader;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    // Получение списка читателей
    public function index()
    {
        return response()->json(Reader::with('loans')->get());
    }

    // Создание читателя
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:readers,email',
            'registered_at' => 'nullable|date',
        ]);

        $reader = Reader::create($validated);

        return response()->json($reader, 201);
    }

    // Получение одного читателя
    public function show(string $id)
    {
        return response()->json(
            Reader::with('loans')->findOrFail($id)
        );
    }

    // Обновление читателя
    public function update(Request $request, string $id)
    {
        $reader = Reader::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:readers,email,' . $reader->id,
            'registered_at' => 'nullable|date',
        ]);

        $reader->update($validated);

        return response()->json($reader);
    }

    // Удаление читателя
    public function destroy(string $id)
    {
        $reader = Reader::findOrFail($id);
        $reader->delete();

        return response()->json([
            'message' => 'Читатель успешно удалён'
        ]);
    }
}
