<?php

namespace App\Contracts;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookRepository
{
    /** @return LengthAwarePaginator<int, Book> */
    public function paginate(): LengthAwarePaginator;

    public function create(string $title, string $author): Book;
}
