<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->input('query', ''));
        $categoryId = (int) $request->input('category', 0);
        $status = $request->input('status', '');
        $sort = $request->input('sort', 'title_asc');

        if (Book::count() === 0) {
            $this->ensureSampleBooksExist();
        }

        $bookQuery = Book::with('category');

        if ($query !== '') {
            $bookQuery->where(function ($subQuery) use ($query) {
                $subQuery->where('title', 'like', "%{$query}%")
                    ->orWhere('author', 'like', "%{$query}%")
                    ->orWhere('publisher', 'like', "%{$query}%")
                    ->orWhere('year', 'like', "%{$query}%")
                    ->orWhere('type', 'like', "%{$query}%")
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$query}%"));
            });
        }

        if ($categoryId > 0) {
            $bookQuery->where('category_id', $categoryId);
        }

        if (in_array($status, ['available', 'borrowed'], true)) {
            $bookQuery->where('status', $status);
        }

        $orderMap = [
            'title_asc' => ['title', 'asc'],
            'title_desc' => ['title', 'desc'],
            'year_asc' => ['year', 'asc'],
            'year_desc' => ['year', 'desc'],
            'latest' => ['created_at', 'desc'],
        ];

        [$orderColumn, $orderDirection] = $orderMap[$sort] ?? $orderMap['title_asc'];
        $bookQuery->orderBy($orderColumn, $orderDirection);

        $books = (clone $bookQuery)->paginate(12)->withQueryString();
        $allBooks = (clone $bookQuery)->get();

        $categoryCounts = $allBooks->groupBy(fn (Book $book) => optional($book->category)->name ?? 'Umum')
            ->map(fn ($booksInCategory) => $booksInCategory->count());

        $featuredBooks = $allBooks->take(4);
        $categories = Category::orderBy('name')->get();

        $aiHint = $query !== ''
            ? 'AI pencarian aktif: hasil diurutkan berdasarkan kecocokan kata kunci pada judul, penulis, penerbit, dan kategori.'
            : 'AI pencarian siap dipakai — masukkan judul, penulis, atau topik buku untuk menyaring koleksi.';

        return view('books.index', compact('books', 'query', 'aiHint', 'categoryCounts', 'featuredBooks', 'categories', 'categoryId', 'status', 'sort'));
    }

    private function ensureSampleBooksExist(): void
    {
        $technologyCategory = Category::firstOrCreate(['name' => 'Teknologi']);
        $fictionCategory = Category::firstOrCreate(['name' => 'Fiksi']);

        Book::updateOrCreate(
            ['title' => 'Belajar Laravel 13', 'type' => 'ebook'],
            [
                'author' => 'Andi Setiawan',
                'publisher' => 'PT Buku Pintar',
                'year' => '2025',
                'category_id' => $technologyCategory->id,
                'ebook_link' => 'ebooks/sample-ebook.pdf',
                'cover_image' => 'covers/laravel-cover.svg',
                'status' => 'available',
                'loan_duration' => 14,
                'fine_per_day' => 2000,
            ]
        );

        Book::updateOrCreate(
            ['title' => 'Jejak Sejarah Nusantara', 'type' => 'physical'],
            [
                'author' => 'Rina Wulandari',
                'publisher' => 'Gramedia Pustaka Utama',
                'year' => '2023',
                'category_id' => $fictionCategory->id,
                'cover_image' => 'covers/history-cover.svg',
                'status' => 'available',
                'loan_duration' => 10,
                'fine_per_day' => 1800,
            ]
        );

        Book::updateOrCreate(
            ['title' => 'Sains untuk Anak', 'type' => 'physical'],
            [
                'author' => 'Dewi Anggraeni',
                'publisher' => 'Mediakita',
                'year' => '2022',
                'category_id' => Category::firstOrCreate(['name' => 'Sains'])->id,
                'cover_image' => 'covers/science-cover.svg',
                'status' => 'available',
                'loan_duration' => 12,
                'fine_per_day' => 1200,
            ]
        );

        Book::updateOrCreate(
            ['title' => 'Bisnis Kreatif dan Inovasi', 'type' => 'ebook'],
            [
                'author' => 'Fajar Nugroho',
                'publisher' => 'Penerbit Bisnis',
                'year' => '2024',
                'category_id' => Category::firstOrCreate(['name' => 'Bisnis'])->id,
                'ebook_link' => 'https://example.com/ebook-business.pdf',
                'cover_image' => 'covers/business-cover.svg',
                'status' => 'available',
                'loan_duration' => 14,
                'fine_per_day' => 2500,
            ]
        );

        Book::updateOrCreate(
            ['title' => 'Novel Petualangan Remaja', 'type' => 'physical'],
            [
                'author' => 'Taufik Hidayat',
                'publisher' => 'Noura Books',
                'year' => '2025',
                'category_id' => Category::firstOrCreate(['name' => 'Petualangan'])->id,
                'cover_image' => 'covers/adventure-cover.svg',
                'status' => 'available',
                'loan_duration' => 15,
                'fine_per_day' => 1700,
            ]
        );

        Book::updateOrCreate(
            ['title' => 'Koleksi Resep Nusantara', 'type' => 'ebook'],
            [
                'author' => 'Mira Santoso',
                'publisher' => 'Dapur Ceria',
                'year' => '2024',
                'category_id' => Category::firstOrCreate(['name' => 'Kuliner'])->id,
                'ebook_link' => 'https://example.com/ebook-resep.pdf',
                'cover_image' => 'covers/cooking-cover.svg',
                'status' => 'available',
                'loan_duration' => 14,
                'fine_per_day' => 1600,
            ]
        );
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:10',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:physical,ebook',
            'ebook_link' => 'nullable|string|max:255',
            'ebook_file' => 'nullable|file|mimes:pdf,epub,mobi,zip,txt|max:10240',
            'status' => 'required|in:available,borrowed',
            'borrower_name' => 'nullable|string|max:255',
            'loan_duration' => 'required|integer|min:1',
            'fine_per_day' => 'required|numeric|min:0',
        ]);

        // If type is ebook, require at least link or uploaded file
        if ($data['type'] === 'ebook' && !$request->file('ebook_file') && empty($data['ebook_link'])) {
            return back()->withErrors(['ebook_link' => 'Masukkan link eBook atau upload file eBook.'])->withInput();
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // Handle uploaded ebook file
        if ($request->hasFile('ebook_file')) {
            $path = $request->file('ebook_file')->store('ebooks', 'public');
            $data['ebook_link'] = $path; // store path relative to storage/app/public
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:10',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:physical,ebook',
            'ebook_link' => 'nullable|string|max:255',
            'ebook_file' => 'nullable|file|mimes:pdf,epub,mobi,zip,txt|max:10240',
            'status' => 'required|in:available,borrowed',
            'borrower_name' => 'nullable|string|max:255',
            'loan_duration' => 'required|integer|min:1',
            'fine_per_day' => 'required|numeric|min:0',
        ]);

        // If type is ebook, require at least link or uploaded file
        if ($data['type'] === 'ebook' && !$request->file('ebook_file') && empty($data['ebook_link']) && empty($book->ebook_link)) {
            return back()->withErrors(['ebook_link' => 'Masukkan link eBook atau upload file eBook.'])->withInput();
        }

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // Handle uploaded ebook file (replace old file)
        if ($request->hasFile('ebook_file')) {
            $path = $request->file('ebook_file')->store('ebooks', 'public');
            // delete old file if exists and is stored in storage
            if ($book->ebook_link && Storage::disk('public')->exists($book->ebook_link)) {
                Storage::disk('public')->delete($book->ebook_link);
            }
            $data['ebook_link'] = $path;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        // delete ebook file if stored
        if ($book->ebook_link && Storage::disk('public')->exists($book->ebook_link)) {
            Storage::disk('public')->delete($book->ebook_link);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
