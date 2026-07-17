<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookLibraryUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_index_shows_cover_and_ebook_actions(): void
    {
        $category = Category::create([
            'name' => 'Teknologi',
        ]);

        Book::create([
            'title' => 'Belajar Laravel',
            'author' => 'Dewi',
            'publisher' => 'Gramedia',
            'year' => '2024',
            'category_id' => $category->id,
            'type' => 'ebook',
            'ebook_link' => 'https://example.com/book.pdf',
            'cover_image' => 'covers/sample.jpg',
            'status' => 'available',
            'borrower_name' => null,
            'loan_duration' => 7,
            'fine_per_day' => 1000,
        ]);

        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSee('Belajar Laravel');
        $response->assertSee('storage/covers/sample.jpg', false);
        $response->assertSee('Pratinjau', false);
        $response->assertSee('Bookmark', false);
    }

    public function test_book_index_populates_sample_books_when_database_is_empty(): void
    {
        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSee('Belajar Laravel');
        $response->assertSee('Pratinjau', false);
    }
}
