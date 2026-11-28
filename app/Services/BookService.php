<?php

namespace App\Services;

use App\Contracts\BookRepository;
use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class BookService
{
    public function __construct(private readonly BookRepository $books) {}

    /** @return LengthAwarePaginator<int, Book> */
    public function listBooks(): LengthAwarePaginator
    {
        return $this->books->paginate();
    }

    public function addBook(string $title, string $author): Book
    {
        return $this->books->create($title, $author);
    }
}
