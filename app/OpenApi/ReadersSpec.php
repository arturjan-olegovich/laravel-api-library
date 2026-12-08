<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Readers',
    description: 'Управление читателями библиотеки'
)]
class ReadersSpec
{
    #[OA\Get(
        path: '/api/readers',
        operationId: 'getReaders',
        summary: 'Получить список читателей',
        tags: ['Readers'],
        responses: [
            new OA\Response(response: 200, description: 'Список читателей получен')
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/readers/{id}',
        operationId: 'getReader',
        summary: 'Получить читателя по ID',
        tags: ['Readers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Читатель найден'),
            new OA\Response(response: 404, description: 'Читатель не найден')
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/readers',
        operationId: 'createReader',
        summary: 'Добавить читателя',
        tags: ['Readers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['full_name'],
                properties: [
                    new OA\Property(property: 'full_name', type: 'string'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true),
                    new OA\Property(property: 'registered_at', type: 'string', format: 'date-time', nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Читатель создан'),
            new OA\Response(response: 422, description: 'Ошибка проверки данных')
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Put(
        path: '/api/readers/{id}',
        operationId: 'updateReader',
        summary: 'Изменить данные читателя',
        tags: ['Readers'],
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
                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true),
                    new OA\Property(property: 'registered_at', type: 'string', format: 'date-time', nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Данные читателя обновлены'),
            new OA\Response(response: 404, description: 'Читатель не найден')
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/readers/{id}',
        operationId: 'deleteReader',
        summary: 'Удалить читателя',
        tags: ['Readers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(response: 200, description: 'Читатель удалён'),
            new OA\Response(response: 404, description: 'Читатель не найден')
        ]
    )]
    public function destroy(): void
    {
    }
}
