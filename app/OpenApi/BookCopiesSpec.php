<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Book Copies',
    description: 'Управление экземплярами книг'
)]
class BookCopiesSpec
{
    #[OA\Get(
        path: '/api/book-copies',
        operationId: 'getBookCopies',
        summary: 'Получить список экземпляров книг',
        tags: ['Book Copies'],
        responses: [
            new OA\Response(response: 200, description: 'Список экземпляров получен')
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/book-copies/{id}',
        operationId: 'getBookCopy',
        summary: 'Получить экземпляр по ID',
        tags: ['Book Copies'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Экземпляр найден'),
            new OA\Response(response: 404, description: 'Экземпляр не найден')
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/book-copies',
        operationId: 'createBookCopy',
        summary: 'Добавить экземпляр книги',
        tags: ['Book Copies'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['book_id', 'inventory_number'],
                properties: [
                    new OA\Property(property: 'book_id', type: 'integer'),
                    new OA\Property(property: 'inventory_number', type: 'string'),
                    new OA\Property(property: 'condition', type: 'string', nullable: true),
                    new OA\Property(property: 'status', type: 'string')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Экземпляр создан'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Put(
        path: '/api/book-copies/{id}',
        operationId: 'updateBookCopy',
        summary: 'Изменить экземпляр книги',
        tags: ['Book Copies'],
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
                    new OA\Property(property: 'book_id', type: 'integer'),
                    new OA\Property(property: 'inventory_number', type: 'string'),
                    new OA\Property(property: 'condition', type: 'string', nullable: true),
                    new OA\Property(property: 'status', type: 'string')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Экземпляр обновлён'),
            new OA\Response(response: 404, description: 'Экземпляр не найден')
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/book-copies/{id}',
        operationId: 'deleteBookCopy',
        summary: 'Удалить экземпляр книги',
        tags: ['Book Copies'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Экземпляр удалён'),
            new OA\Response(response: 404, description: 'Экземпляр не найден')
        ]
    )]
    public function destroy(): void
    {
    }
}
