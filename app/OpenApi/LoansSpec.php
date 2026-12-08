<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Loans',
    description: 'Управление выдачей книг читателям'
)]
class LoansSpec
{
    #[OA\Get(
        path: '/api/loans',
        operationId: 'getLoans',
        summary: 'Получить список выдач',
        tags: ['Loans'],
        responses: [
            new OA\Response(response: 200, description: 'Список выдач получен')
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/loans/{id}',
        operationId: 'getLoan',
        summary: 'Получить выдачу по ID',
        tags: ['Loans'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Выдача найдена'),
            new OA\Response(response: 404, description: 'Выдача не найдена')
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/loans',
        operationId: 'createLoan',
        summary: 'Оформить выдачу книги',
        tags: ['Loans'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['reader_id', 'book_copy_id', 'issue_date', 'due_date'],
                properties: [
                    new OA\Property(property: 'reader_id', type: 'integer'),
                    new OA\Property(property: 'book_copy_id', type: 'integer'),
                    new OA\Property(property: 'issue_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'due_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'returned_at', type: 'string', format: 'date-time', nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Выдача оформлена'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Put(
        path: '/api/loans/{id}',
        operationId: 'updateLoan',
        summary: 'Изменить данные выдачи',
        tags: ['Loans'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'reader_id', type: 'integer'),
                    new OA\Property(property: 'book_copy_id', type: 'integer'),
                    new OA\Property(property: 'issue_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'due_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'returned_at', type: 'string', format: 'date-time', nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Данные выдачи обновлены'),
            new OA\Response(response: 404, description: 'Выдача не найдена')
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/loans/{id}',
        operationId: 'deleteLoan',
        summary: 'Удалить запись о выдаче',
        tags: ['Loans'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Запись о выдаче удалена'),
            new OA\Response(response: 404, description: 'Выдача не найдена')
        ]
    )]
    public function destroy(): void
    {
    }
}
