@extends('layouts.app')

@section('brand-mark', 'P')
@section('brand-title', 'Perpustakaan')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Sistem Informasi Perpustakaan</p>
                <h1 class="panel-title">Kelola Koleksi Buku dengan Mudah</h1>
                <p class="panel-copy">Lihat semua buku, edit informasi, atau tambahkan koleksi baru dengan tampilan yang bersih dan modern.</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku Baru</a>
        </div>

        <div class="hero-grid">
            <div class="stat-card">
                <span class="stat-number">{{ $books->count() }}</span>
                <span class="stat-label">Total Koleksi</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $books->where('type', 'ebook')->count() }}</span>
                <span class="stat-label">eBook</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $books->where('status', 'available')->count() }}</span>
                <span class="stat-label">Buku Tersedia</span>
            </div>
        </div>

        <div class="hero-highlights">
            <article class="highlight-card">
                <div class="highlight-icon">📚</div>
                <h3>Ragam Genre</h3>
                <p>Fiksi, sains, bisnis, kuliner, dan teknologi hadir dalam satu katalog yang lengkap.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon">🚀</div>
                <h3>Cepat & Mudah</h3>
                <p>Cari dan kelola buku dengan antarmuka yang responsif dan mudah digunakan.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon">✨</div>
                <h3>Perpustakaan Modern</h3>
                <p>Tampilan yang dirancang untuk memberikan suasana baca yang menyenangkan.</p>
            </article>
        </div>

        <div class="collection-summary">
            <h2>Koleksi yang Beragam</h2>
            <p class="panel-copy">Temukan buku pendidikan, fiksi, bisnis, teknologi, kuliner, dan petualangan dalam satu perpustakaan yang menarik.</p>
            <div class="category-grid">
                @foreach($categoryCounts as $category => $count)
                    <span class="category-chip">{{ $category }} · {{ $count }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="panel featured-panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Koleksi Unggulan</p>
                <h2 class="panel-title">Pilihan Buku Teratas</h2>
                <p class="panel-copy">Sajian buku pilihan dari berbagai genre untuk membangkitkan rasa ingin tahu dan inspirasi baca.</p>
            </div>
        </div>
        <div class="featured-grid">
            @foreach($featuredBooks as $book)
                <div class="featured-card">
                    <div class="featured-cover">
                        @if(!empty($book->cover_image))
                            <img src="{{ filter_var($book->cover_image, FILTER_VALIDATE_URL) ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="Cover {{ $book->title }}">
                        @else
                            <div class="book-cover-placeholder">
                                <span>{{ \Illuminate\Support\Str::limit($book->title, 20) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="featured-content">
                        <span class="badge badge-secondary">{{ $book->category->name ?? 'Umum' }}</span>
                        <h3>{{ $book->title }}</h3>
                        <p>{{ $book->author }} · {{ $book->year ?: 'Tahun tidak diketahui' }}</p>
                        <div class="featured-actions">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-small">Edit</a>
                            @if($book->type === 'ebook' && $book->ebook_link)
                                @php
                                    $link = filter_var($book->ebook_link, FILTER_VALIDATE_URL) ? $book->ebook_link : asset('storage/' . $book->ebook_link);
                                @endphp
                                <a href="{{ $link }}" target="_blank" class="btn btn-primary btn-small">Buka eBook</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Daftar Buku</p>
                <h2 class="panel-title">Koleksi Buku</h2>
                <p class="panel-copy">Gunakan pencarian AI untuk menemukan buku berdasarkan judul, penulis, penerbit, atau kategori yang Anda butuhkan.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('books.index') }}" class="search-box" style="display:grid; gap:0.85rem; margin-bottom:1.25rem;">
            <div class="filter-row">
                <div class="form-field">
                    <label for="query">Cari buku dengan AI</label>
                    <input id="query" name="query" type="text" value="{{ old('query', $query) }}" placeholder="Contoh: algoritma, sejarah, penerbit gramedia, ebook...">
                </div>
                <div class="form-field">
                    <label for="category">Filter Kategori</label>
                    <select id="category" name="category">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category', $categoryId) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="status">Status Buku</label>
                    <select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="available" @selected(old('status', $status) === 'available')>Tersedia</option>
                        <option value="borrowed" @selected(old('status', $status) === 'borrowed')>Dipinjam</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="sort">Urutkan</label>
                    <select id="sort" name="sort">
                        <option value="title_asc" @selected(old('sort', $sort) === 'title_asc')>Judul A-Z</option>
                        <option value="title_desc" @selected(old('sort', $sort) === 'title_desc')>Judul Z-A</option>
                        <option value="year_desc" @selected(old('sort', $sort) === 'year_desc')>Tahun Terbaru</option>
                        <option value="year_asc" @selected(old('sort', $sort) === 'year_asc')>Tahun Tertua</option>
                        <option value="latest" @selected(old('sort', $sort) === 'latest')>Terbaru di Tambah</option>
                    </select>
                </div>
            </div>
            <div class="button-group" style="margin-top:0;">
                <button type="submit" class="btn btn-primary">Cari Buku</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="ai-note" style="border:1px solid rgba(139,92,246,0.18); background:rgba(139,92,246,0.08); border-radius:1rem; padding:0.9rem 1rem; color:#ddd6fe; margin-bottom:1rem;">
            {{ $aiHint }}
        </div>

        @if($books->isEmpty())
            <p class="panel-copy">Belum ada buku pada saat ini. Silakan tambahkan buku baru untuk memulai koleksi perpustakaan.</p>
        @else
            <div class="book-grid">
                @foreach($books as $book)
                    <article class="book-card">
                        <div class="book-cover">
                            @if(!empty($book->cover_image))
                                <img src="{{ filter_var($book->cover_image, FILTER_VALIDATE_URL) ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="Cover {{ $book->title }}">
                            @else
                                <div class="book-cover-placeholder">
                                    <span>{{ \Illuminate\Support\Str::limit($book->title, 20) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="book-card-body">
                            <div class="book-badges">
                                <span class="badge badge-{{ $book->status }}">{{ ucfirst($book->status) }}</span>
                                <span class="badge badge-secondary">{{ $book->type === 'ebook' ? 'eBook' : 'Fisik' }}</span>
                            </div>
                            <h3>{{ $book->title }}</h3>
                            <p class="book-meta">{{ $book->author }} • {{ $book->publisher ?: 'Tanpa penerbit' }}</p>
                            <p class="book-description">Kategori: {{ $book->category->name ?? '-' }} · {{ $book->year ?: 'Tahun tidak diketahui' }}</p>
                            <div class="book-actions">
                                @if($book->type === 'ebook' && $book->ebook_link)
                                    @php
                                        $link = filter_var($book->ebook_link, FILTER_VALIDATE_URL) ? $book->ebook_link : asset('storage/' . $book->ebook_link);
                                    @endphp
                                    <a href="{{ $link }}" target="_blank" class="btn btn-secondary btn-small">Buka eBook</a>
                                @else
                                    <span class="btn btn-secondary btn-small">Buku Fisik</span>
                                @endif
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-small">Edit</a>
                            </div>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination-wrapper">
                {{ $books->links() }}
            </div>
        @endif
    </section>

@endsection
