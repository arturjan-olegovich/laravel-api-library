<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // Получение списка выдач
    public function index()
    {
        return response()->json(
            Loan::with(['reader', 'bookCopy.book'])->get()
        );
    }

    // Создание выдачи
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reader_id' => 'required|integer|exists:readers,id',
            'book_copy_id' => 'required|integer|exists:book_copies,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'returned_at' => 'nullable|date|after_or_equal:issue_date',
        ]);

        $loan = Loan::create($validated);

        return response()->json(
            $loan->load(['reader', 'bookCopy.book']),
            201
        );
    }

    // Получение одной выдачи
    public function show(string $id)
    {
        return response()->json(
            Loan::with(['reader', 'bookCopy.book'])->findOrFail($id)
        );
    }

    // Обновление выдачи
    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'reader_id' => 'sometimes|required|integer|exists:readers,id',
            'book_copy_id' => 'sometimes|required|integer|exists:book_copies,id',
            'issue_date' => 'sometimes|required|date',
            'due_date' => 'sometimes|required|date',
            'returned_at' => 'nullable|date',
        ]);

        $loan->update($validated);

        return response()->json(
            $loan->load(['reader', 'bookCopy.book'])
        );
    }

    // Удаление выдачи
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->delete();

        return response()->json([
            'message' => 'Запись о выдаче успешно удалена'
        ]);
    }
}
