<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Library API',
    version: '1.0.0',
    description: 'REST API для управления библиотекой'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Локальный сервер'
)]
#[OA\Tag(
    name: 'Books',
    description: 'Управление книгами'
)]
class OpenApiSpec
{
    #[OA\Get(
        path: '/api/books',
        operationId: 'getBooks',
        summary: 'Получить список книг',
        tags: ['Books'],
        responses: [
            new OA\Response(response: 200, description: 'Список книг')
        ]
    )]
    public function getBooks(): void {}

    #[OA\Get(
        path: '/api/books/{id}',
        operationId: 'getBook',
        summary: 'Получить книгу по ID',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Книга найдена'),
            new OA\Response(response: 404, description: 'Книга не найдена')
        ]
    )]
    public function getBook(): void {}

    #[OA\Post(
        path: '/api/books',
        operationId: 'createBook',
        summary: 'Добавить книгу',
        tags: ['Books'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Мастер и Маргарита'),
                    new OA\Property(property: 'isbn', type: 'string', example: '9785171234567'),
                    new OA\Property(property: 'year', type: 'integer', example: 1967),
                    new OA\Property(property: 'publisher', type: 'string', example: 'Эксмо'),
                    new OA\Property(property: 'author_ids', type: 'array', items: new OA\Items(type: 'integer'), example: [1]),
                    new OA\Property(property: 'genre_ids', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 3])
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Книга создана'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function createBook(): void {}

    #[OA\Put(
        path: '/api/books/{id}',
        operationId: 'updateBook',
        summary: 'Изменить книгу',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Мастер и Маргарита'),
                    new OA\Property(property: 'isbn', type: 'string', example: '9785171234567'),
                    new OA\Property(property: 'year', type: 'integer', example: 1966),
                    new OA\Property(property: 'publisher', type: 'string', example: 'АСТ'),
                    new OA\Property(property: 'author_ids', type: 'array', items: new OA\Items(type: 'integer')),
                    new OA\Property(property: 'genre_ids', type: 'array', items: new OA\Items(type: 'integer'))
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Книга обновлена'),
            new OA\Response(response: 404, description: 'Книга не найдена')
        ]
    )]
    public function updateBook(): void {}

    #[OA\Delete(
        path: '/api/books/{id}',
        operationId: 'deleteBook',
        summary: 'Удалить книгу',
        tags: ['Books'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Книга успешно удалена'),
            new OA\Response(response: 404, description: 'Книга не найдена')
        ]
    )]
    public function deleteBook(): void {}
}
