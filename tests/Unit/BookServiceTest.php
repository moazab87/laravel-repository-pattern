<?php

namespace Tests\Unit;

use App\Contracts\BookRepository;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\TestCase;

final class BookServiceTest extends TestCase
{
    public function test_it_returns_the_repository_page(): void
    {
        $page = $this->createStub(LengthAwarePaginator::class);
        $books = $this->createMock(BookRepository::class);
        $books->expects($this->once())->method('paginate')->willReturn($page);

        $this->assertSame($page, (new BookService($books))->listBooks());
    }

    public function test_it_delegates_creation_to_the_repository(): void
    {
        $book = new Book(['title' => 'The Paper Lighthouse', 'author' => 'Mira Vale']);
        $books = $this->createMock(BookRepository::class);
        $books->expects($this->once())
            ->method('create')
            ->with('The Paper Lighthouse', 'Mira Vale')
            ->willReturn($book);

        $this->assertSame($book, (new BookService($books))->addBook('The Paper Lighthouse', 'Mira Vale'));
    }
}
