<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Authors',
    description: 'Управление авторами книг'
)]
class AuthorsSpec
{
    #[OA\Get(
        path: '/api/authors',
        operationId: 'getAuthors',
        summary: 'Получить список авторов',
        tags: ['Authors'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Список авторов успешно получен'
            )
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/authors/{id}',
        operationId: 'getAuthor',
        summary: 'Получить автора по ID',
        tags: ['Authors'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Автор найден'),
            new OA\Response(response: 404, description: 'Автор не найден')
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/authors',
        operationId: 'createAuthor',
        summary: 'Добавить автора',
        tags: ['Authors'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['full_name'],
                properties: [
                    new OA\Property(property: 'full_name', type: 'string'),
                    new OA\Property(property: 'birth_date', type: 'string', format: 'date', nullable: true),
                    new OA\Property(property: 'country', type: 'string', nullable: true),
                    new OA\Property(
                        property: 'book_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Автор создан'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Put(
        path: '/api/authors/{id}',
        operationId: 'updateAuthor',
        summary: 'Изменить автора',
        tags: ['Authors'],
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
                    new OA\Property(property: 'full_name', type: 'string'),
                    new OA\Property(property: 'birth_date', type: 'string', format: 'date', nullable: true),
                    new OA\Property(property: 'country', type: 'string', nullable: true),
                    new OA\Property(
                        property: 'book_ids',
                        type: 'array',
                        items: new OA\Items(type: 'integer')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Автор обновлён'),
            new OA\Response(response: 404, description: 'Автор не найден')
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/authors/{id}',
        operationId: 'deleteAuthor',
        summary: 'Удалить автора',
        tags: ['Authors'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Автор удалён'),
            new OA\Response(response: 404, description: 'Автор не найден')
        ]
    )]
    public function destroy(): void
    {
    }
}
