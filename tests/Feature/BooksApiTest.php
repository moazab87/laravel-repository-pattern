<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

final class BooksApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_and_lists_a_book(): void
    {
        $input = ['title' => 'The Paper Lighthouse', 'author' => 'Mira Vale'];

        $this->postJson('/api/books', $input + ['id' => 999])
            ->assertCreated()
            ->assertExactJson(['data' => ['id' => 1] + $input]);

        $this->assertDatabaseHas('books', ['id' => 1] + $input);

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonPath('data.0.title', $input['title'])
            ->assertJsonPath('meta.total', 1);
    }

    public function test_it_rejects_invalid_input_with_json_even_without_an_accept_header(): void
    {
        $this->post('/api/books', ['title' => str_repeat('a', 161), 'author' => ['invalid']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'author']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_a_query_string_cannot_supply_creation_fields(): void
    {
        $this->postJson('/api/books?title=Query+title&author=Query+author')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'author']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_it_paginates_books_with_newest_ids_first(): void
    {
        foreach (range(1, 11) as $number) {
            Book::query()->create(['title' => "Notebook {$number}", 'author' => 'Mira Vale']);
        }

        $this->getJson('/api/books')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('data.0.id', 11)
            ->assertJsonPath('meta.last_page', 2);

        $this->getJson('/api/books?page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', 1);
    }
}
