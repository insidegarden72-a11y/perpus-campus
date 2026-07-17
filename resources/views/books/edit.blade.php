@extends('layouts.app')

@section('brand-mark', 'P')
@section('brand-title', 'Perpustakaan')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Perbarui Koleksi</p>
                <h1 class="panel-title">Edit Buku</h1>
                <p class="panel-copy">Ubah detail buku dengan cepat agar katalog tetap rapi dan akurat.</p>
            </div>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST" class="form-grid" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="title">Judul Buku</label>
                <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="form-field">
                <label for="author">Penulis</label>
                <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" required>
            </div>
            <div class="form-field">
                <label for="publisher">Penerbit</label>
                <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}">
            </div>
            <div class="form-field">
                <label for="year">Tahun Terbit</label>
                <input type="text" name="year" id="year" value="{{ old('year', $book->year) }}">
            </div>
            <div class="form-field">
                <label for="cover_image">Cover Buku (opsional)</label>
                <input type="file" name="cover_image" id="cover_image" accept="image/*">
                @if($book->cover_image && Storage::disk('public')->exists($book->cover_image))
                    <p class="form-help">Cover saat ini: <a href="{{ asset('storage/' . $book->cover_image) }}" target="_blank">Lihat cover</a></p>
                @endif
                <p class="form-help">Unggah gambar cover untuk mempercantik tampilan katalog buku.</p>
            </div>
            <div class="form-field">
                <label for="loan_duration">Masa Peminjaman (hari)</label>
                <input type="number" name="loan_duration" id="loan_duration" value="{{ old('loan_duration', $book->loan_duration) }}" min="1" required>
            </div>
            <div class="form-field">
                <label for="fine_per_day">Denda per Hari</label>
                <input type="number" name="fine_per_day" id="fine_per_day" value="{{ old('fine_per_day', $book->fine_per_day) }}" min="0" step="0.01" required>
            </div>
            <div class="form-field">
                <label for="borrower_name">Nama Peminjam</label>
                <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name', $book->borrower_name) }}">
            </div>
            <div class="form-field">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="type">Jenis Koleksi</label>
                <select name="type" id="type" required>
                    <option value="physical" @selected(old('type', $book->type) == 'physical')>Buku Fisik</option>
                    <option value="ebook" @selected(old('type', $book->type) == 'ebook')>eBook</option>
                </select>
            </div>
            <div class="form-field">
                <label for="ebook_link">Link atau Path eBook</label>
                <input type="text" name="ebook_link" id="ebook_link" value="{{ old('ebook_link', $book->ebook_link) }}" placeholder="contoh: https://... atau /storage/ebooks/file.pdf">
                <p class="form-help">Isi jika buku adalah eBook. Atau upload file PDF/EPUB di bawah.</p>
            </div>
            <div class="form-field">
                <label for="ebook_file">Upload File eBook (opsional)</label>
                <input type="file" name="ebook_file" id="ebook_file" accept=".pdf,.epub,.mobi,.zip,.txt">
                @if($book->type === 'ebook' && $book->ebook_link)
                    <p class="form-help">File/Link saat ini: 
                        @if(filter_var($book->ebook_link, FILTER_VALIDATE_URL))
                            <a href="{{ $book->ebook_link }}" target="_blank">Buka</a>
                        @else
                            <a href="{{ asset('storage/' . $book->ebook_link) }}" target="_blank">Buka</a>
                        @endif
                    </p>
                @endif
                <p class="form-help">Mengunggah file akan menggantikan file eBook lama jika ada.</p>
            </div>
            <div class="form-field">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="available" @selected(old('status', $book->status) == 'available')>Tersedia</option>
                    <option value="borrowed" @selected(old('status', $book->status) == 'borrowed')>Dipinjam</option>
                </select>
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Buku</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection
