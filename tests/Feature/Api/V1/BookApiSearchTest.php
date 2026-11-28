<?php

namespace Tests\Feature\Api\V1;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_list_can_be_searched_by_zero_keyword(): void
    {
        $user = User::factory()->create();

        $genre = Genre::create([
            'name' => '技術書',
        ]);

        $firstBook = Book::create([
            'user_id' => $user->id,
            'title' => 'Laravel 10入門',
            'author' => '山田太郎',
            'isbn' => '9781234567890',
            'published_date' => '2026-10-25',
            'description' => null,
            'image_url' => null,
        ]);

        $secondBook = Book::create([
            'user_id' => $user->id,
            'title' => 'PHP入門',
            'author' => '鈴木花子',
            'isbn' => '9781234567891',
            'published_date' => '2026-10-25',
            'description' => null,
            'image_url' => null,
        ]);

        $firstBook->genres()->attach($genre->id);
        $secondBook->genres()->attach($genre->id);

        $response = $this->getJson('/api/v1/books?keyword=0');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Laravel 10入門');
    }
}
