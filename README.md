# Library REST API

REST API для управления библиотекой, разработанный на Laravel.

Проект создан в рамках самостоятельного изучения backend-разработки, принципов REST API, работы с реляционными базами данных и Eloquent ORM.

## Стек технологий

- PHP 8.3+
- Laravel 13
- Eloquent ORM
- Composer
- Swagger / OpenAPI
- Git

## Функциональность

- Управление книгами.
- Управление авторами и жанрами.
- Регистрация и управление читателями.
- Учёт физических экземпляров книг.
- Учёт выдачи и возврата книг.
- CRUD-операции для всех основных сущностей.
- Валидация входящих данных.
- Работа со связями между моделями.
- Получение данных в формате JSON.

## Структура базы данных

| Сущность | Описание |
|---|---|
| Book | Книги |
| Author | Авторы |
| Genre | Жанры |
| Reader | Читатели |
| BookCopy | Физические экземпляры книг |
| Loan | Выдачи книг |

### Связи между сущностями

- Book — Author: многие ко многим (Many-to-Many).
- Book — Genre: многие ко многим (Many-to-Many).
- Book — BookCopy: один ко многим (One-to-Many).
- BookCopy — Loan: один ко многим (One-to-Many).
- Reader — Loan: один ко многим (One-to-Many).

## API Endpoints

| Ресурс | Маршрут |
|---|---|
| Книги | `/api/books` |
| Авторы | `/api/authors` |
| Жанры | `/api/genres` |
| Читатели | `/api/readers` |
| Экземпляры книг | `/api/book-copies` |
| Выдачи книг | `/api/loans` |

Для каждого ресурса доступны стандартные CRUD-операции.

### Пример на ресурсе Books

| Метод | Маршрут | Описание |
|---|---|---|
| GET | `/api/books` | Получение списка книг |
| GET | `/api/books/{id}` | Получение книги по ID |
| POST | `/api/books` | Создание книги |
| PUT/PATCH | `/api/books/{id}` | Обновление книги |
| DELETE | `/api/books/{id}` | Удаление книги |

## Установка и запуск

### 1. Клонирование репозитория

```bash
git clone https://github.com/arturjan-olegovich/laravel-api-library.git
cd laravel-api-library
```

### 2. Установка зависимостей

```bash
composer install
```

### 3. Настройка окружения

```bash
cp .env.example .env
php artisan key:generate
```

Настройте подключение к базе данных в файле `.env`.

### 4. Выполнение миграций

```bash
php artisan migrate
```

### 5. Запуск приложения

```bash
php artisan serve
```

После запуска API будет доступен по адресу:

```text
http://127.0.0.1:8000/api
```

## Пример API-запроса

Получение списка книг:

```bash
curl -X GET http://127.0.0.1:8000/api/books \
  -H "Accept: application/json"
```

Для просмотра всех зарегистрированных маршрутов:

```bash
php artisan route:list --path=api
```

## Структура проекта

```text
app/
├── Http/
│   └── Controllers/
└── Models/

database/
├── migrations/
├── factories/
└── seeders/

routes/
└── api.php

config/
tests/
```

- `Controllers` — обработка HTTP-запросов и реализация CRUD-операций.
- `Models` — модели данных и описание связей между сущностями.
- `Migrations` — создание и изменение структуры базы данных.
- `Routes` — регистрация маршрутов API.
- `Seeders` — заполнение базы данных начальными данными.





