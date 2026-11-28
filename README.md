# Laravel Repository Pattern

A two-endpoint Books API focused on the boundary between application logic and persistence. A Laravel service provider binds the repository contract to an Eloquent adapter, and service tests can substitute that contract with a test double.

For a reusable REST API structure with full CRUD, pagination, and consistent errors, see [Laravel Backend Starter](https://github.com/moazab87/laravel-backend-starter).

## Features

- Create books with validated JSON and list them in descending ID order.
- Swap the persistence implementation through a Laravel container binding.

## Run locally

Use PHP 8.4.1 or later, Composer, and PHP's PDO SQLite extension.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve --host=127.0.0.1
```

Run the example on localhost. Both routes are open for local demonstration.

```bash
curl -i http://127.0.0.1:8000/api/books \
  -H 'Content-Type: application/json' \
  -d '{"title":"The Paper Lighthouse","author":"Mira Vale"}'

curl -s 'http://127.0.0.1:8000/api/books?page=1'
```

- `POST /api/books` accepts a title and author and responds with `201` and the created book. Invalid input returns `422` with field errors.
- `GET /api/books` returns ten books per page, ordered by descending ID, with pagination links and metadata.

## How the pieces fit

```mermaid
flowchart LR
    HTTP[Books API] --> Controller[BookController]
    Controller --> Service[BookService]
    Service --> Contract[BookRepository interface]
    Contract --> Adapter[EloquentBookRepository]
    Adapter --> DB[(SQLite)]
```

- `StoreBookRequest` validates incoming fields. `BookResource` owns the JSON shape.
- `BookController` delegates application operations and returns HTTP responses.
- `BookService` receives the interface by constructor injection. Its current operations delegate directly to persistence.
- `AppServiceProvider` binds the interface to `EloquentBookRepository`, which owns query construction, ordering, and persistence.

The contract exposes the Eloquent model and Laravel's paginator to keep the example small. It provides a seam for replacing query behavior in tests, while callers still depend on Laravel types.

## Run the tests

```bash
composer test
```

Feature tests exercise the routes, validation, container wiring, and persistence using in-memory SQLite. Plain PHPUnit tests check service delegation with a repository mock.

## Scope and limitations

The demo exposes create and paginated list operations on localhost. The repository contract uses Laravel models and pagination types. Listing uses offset pagination, so the visible pages can shift as books are added.
