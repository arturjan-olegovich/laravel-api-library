<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Genres',
    description: 'Управление жанрами книг'
)]
class GenresSpec
{
    #[OA\Get(
        path: '/api/genres',
        operationId: 'getGenres',
        summary: 'Получить список жанров',
        tags: ['Genres'],
        responses: [
            new OA\Response(response: 200, description: 'Список жанров получен')
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/genres/{id}',
        operationId: 'getGenre',
        summary: 'Получить жанр по ID',
        tags: ['Genres'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Жанр найден'),
            new OA\Response(response: 404, description: 'Жанр не найден')
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/genres',
        operationId: 'createGenre',
        summary: 'Добавить жанр',
        tags: ['Genres'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(
                        property: 'book_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Жанр создан'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Put(
        path: '/api/genres/{id}',
        operationId: 'updateGenre',
        summary: 'Изменить жанр',
        tags: ['Genres'],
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
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(
                        property: 'book_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Жанр обновлён'),
            new OA\Response(response: 404, description: 'Жанр не найден')
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/genres/{id}',
        operationId: 'deleteGenre',
        summary: 'Удалить жанр',
        tags: ['Genres'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Жанр удалён'),
            new OA\Response(response: 404, description: 'Жанр не найден')
        ]
    )]
    public function destroy(): void
    {
    }
}
