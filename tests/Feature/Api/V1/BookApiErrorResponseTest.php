<?php

namespace Tests\Feature\Api\V1;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookApiErrorResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_book_returns_json_not_found(): void
    {
        $response = $this->get('/api/v1/books/999999');

        $response
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_updating_missing_book_returns_json_not_found(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->put('/api/v1/books/999999');

        $response
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_deleting_missing_book_returns_json_not_found(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->delete('/api/v1/books/999999');

        $response
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_unauthenticated_creation_returns_json_unauthorized(): void
    {
        $response = $this->post('/api/v1/books');

        $response
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_unauthenticated_update_returns_json_unauthorized(): void
    {
        $response = $this->put('/api/v1/books/999999');

        $response
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_unauthenticated_deletion_returns_json_unauthorized(): void
    {
        $response = $this->delete('/api/v1/books/999999');

        $response
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_invalid_book_data_returns_json_validation_errors(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->post('/api/v1/books', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'author',
                'isbn',
                'genres',
            ]);
    }

    public function test_other_user_update_returns_json_forbidden(): void
    {
        $book = $this->createBook();
        $genre = Genre::create(['name' => '小説']);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->put('/api/v1/books/'.$book->id, [
            'title' => '更新後の書籍',
            'author' => 'テスト著者',
            'isbn' => $book->isbn,
            'published_date' => '2026-10-25',
            'description' => null,
            'image_url' => null,
            'genres' => [$genre->id],
        ]);

        $response
            ->assertForbidden()
            ->assertJsonStructure(['message']);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '既存書籍',
        ]);
    }

    public function test_other_user_update_with_invalid_data_returns_json_forbidden(): void
    {
        $book = $this->createBook();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->put('/api/v1/books/'.$book->id, []);

        $response
            ->assertForbidden()
            ->assertJsonStructure(['message']);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '既存書籍',
        ]);
    }

    public function test_owner_update_with_invalid_data_returns_json_validation_errors(): void
    {
        $book = $this->createBook();

        Sanctum::actingAs(User::findOrFail($book->user_id));

        $response = $this->put('/api/v1/books/'.$book->id, []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'author',
                'isbn',
                'genres',
            ]);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '既存書籍',
        ]);
    }

    public function test_other_user_deletion_returns_json_forbidden(): void
    {
        $book = $this->createBook();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->delete('/api/v1/books/'.$book->id);

        $response
            ->assertForbidden()
            ->assertJsonStructure(['message']);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }

    private function createBook(): Book
    {
        return Book::create([
            'user_id' => User::factory()->create()->id,
            'title' => '既存書籍',
            'author' => '既存著者',
            'isbn' => '9781234567890',
            'published_date' => '2026-10-25',
            'description' => null,
            'image_url' => null,
        ]);
    }
}
