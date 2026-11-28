<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class BookController
{
    public function __construct(private readonly BookService $books) {}

    public function index(): AnonymousResourceCollection
    {
        return BookResource::collection($this->books->listBooks());
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = $this->books->addBook($request->validated('title'), $request->validated('author'));

        return (new BookResource($book))->response()->setStatusCode(201);
    }
}
