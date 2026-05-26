<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->orderBy('title')->get();

        return view('books.index', compact('books'));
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
