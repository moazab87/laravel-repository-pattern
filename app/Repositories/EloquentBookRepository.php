<?php

namespace App\Repositories;

use App\Contracts\BookRepository;
use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentBookRepository implements BookRepository
{
    public function paginate(): LengthAwarePaginator
    {
        return Book::query()->orderByDesc('id')->paginate(10);
    }

    public function create(string $title, string $author): Book
    {
        return Book::query()->create(['title' => $title, 'author' => $author]);
    }
}
