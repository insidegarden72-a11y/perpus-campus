<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookEbookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::where('name', 'Teknologi')->first();

        if (!$category) {
            $category = Category::create(['name' => 'Teknologi']);
        }

        Book::updateOrCreate(
            [
                'title' => 'Belajar Laravel 13',
                'type' => 'ebook',
            ],
            [
                'author' => 'Andi Setiawan',
                'publisher' => 'PT Buku Pintar',
                'year' => '2025',
                'category_id' => $category->id,
                'ebook_link' => 'storage/ebooks/sample-ebook.pdf',
                'cover_image' => 'covers/laravel-cover.svg',
                'status' => 'available',
                'loan_duration' => 14,
                'fine_per_day' => 2000,
            ]
        );

        Book::updateOrCreate(
            [
                'title' => 'PHP Modern untuk Pemula',
                'type' => 'physical',
            ],
            [
                'author' => 'Bambang Riyanto',
                'publisher' => 'Elexmedia Komputindo',
                'year' => '2024',
                'category_id' => $category->id,
                'cover_image' => 'covers/php-cover.svg',
                'status' => 'available',
                'loan_duration' => 7,
                'fine_per_day' => 1500,
            ]
        );
    }
}
