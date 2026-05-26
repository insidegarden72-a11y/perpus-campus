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
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Daftar Buku</p>
                <h2 class="panel-title">Koleksi Buku</h2>
            </div>
        </div>

        @if($books->isEmpty())
            <p class="panel-copy">Belum ada buku pada saat ini. Silakan tambahkan buku baru untuk memulai koleksi perpustakaan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Jenis</th>
                            <th>Link eBook</th>
                            <th>Masa Pinjam</th>
                            <th>Denda/hari</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Nama Peminjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->publisher ?: '-' }}</td>
                                <td>{{ $book->year ?: '-' }}</td>
                                <td>{{ $book->type === 'ebook' ? 'eBook' : 'Buku Fisik' }}</td>
                                <td>
                                    @if($book->type === 'ebook' && $book->ebook_link)
                                        @php
                                            $link = filter_var($book->ebook_link, FILTER_VALIDATE_URL) ? $book->ebook_link : asset('storage/' . $book->ebook_link);
                                        @endphp
                                        <a href="{{ $link }}" target="_blank">Buka eBook</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $book->loan_duration }} hari</td>
                                <td>Rp {{ number_format($book->fine_per_day, 0, ',', '.') }}</td>
                                <td>{{ $book->category->name }}</td>
                                <td><span class="badge badge-{{ $book->status }}">{{ ucfirst($book->status) }}</span></td>
                                <td>{{ $book->borrower_name ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline-block; margin-left:0.5rem;" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
