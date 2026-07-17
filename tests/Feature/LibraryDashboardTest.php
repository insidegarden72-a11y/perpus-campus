<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_ebook_books_in_library_collection_even_when_not_among_latest_six(): void
    {
        $category = Category::create(['name' => 'Teknologi']);

        $ebookBook = Book::create([
            'title' => 'Panduan eBook',
            'author' => 'Author',
            'publisher' => 'Penerbit',
            'year' => '2024',
            'category_id' => $category->id,
            'type' => 'ebook',
            'ebook_link' => 'https://example.com/ebook.pdf',
            'status' => 'available',
            'loan_duration' => 7,
            'fine_per_day' => 500,
        ]);

        foreach (range(1, 6) as $index) {
            Book::create([
                'title' => "Buku Fisik {$index}",
                'author' => 'Author',
                'publisher' => 'Penerbit',
                'year' => '2024',
                'category_id' => $category->id,
                'type' => 'physical',
                'status' => 'available',
                'loan_duration' => 7,
                'fine_per_day' => 500,
            ]);
        }

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($ebookBook->title);
    }
}
