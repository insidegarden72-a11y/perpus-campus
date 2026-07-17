<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_library_index_can_search_books_by_query(): void
    {
        $category = Category::create(['name' => 'Teknologi']);

        Book::create([
            'title' => 'Algoritma dan Struktur Data',
            'author' => 'Budi Santoso',
            'publisher' => 'Penerbit A',
            'year' => '2024',
            'category_id' => $category->id,
            'type' => 'physical',
            'status' => 'available',
            'loan_duration' => 7,
            'fine_per_day' => 500,
        ]);

        Book::create([
            'title' => 'Fisika Dasar',
            'author' => 'Dewi Lestari',
            'publisher' => 'Penerbit B',
            'year' => '2023',
            'category_id' => $category->id,
            'type' => 'physical',
            'status' => 'available',
            'loan_duration' => 7,
            'fine_per_day' => 500,
        ]);

        $response = $this->get(route('books.index', ['query' => 'algoritma']));

        $response->assertOk();
        $response->assertSee('Algoritma dan Struktur Data');
        $response->assertDontSee('Fisika Dasar');
    }
}
