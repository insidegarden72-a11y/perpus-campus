@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Dashboard Sekolah</p>
                <h1 class="panel-title">Selamat datang di sistem sekolah</h1>
                <p class="panel-copy">Kelola data siswa, guru, mata pelajaran, kehadiran, nilai, ekstrakurikuler, dan materi pelajaran dengan mudah.</p>
            </div>
        </div>

        <div class="hero-grid">
            <div class="stat-card">
                <span class="stat-number">{{ $students }}</span>
                <span class="stat-label">Siswa Terdaftar</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $teachers }}</span>
                <span class="stat-label">Guru Terdaftar</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $subjects }}</span>
                <span class="stat-label">Mata Pelajaran</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $attendances }}</span>
                <span class="stat-label">Data Kehadiran</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $grades }}</span>
                <span class="stat-label">Rekap Nilai</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $extracurriculars }}</span>
                <span class="stat-label">Ekstrakurikuler</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $materials }}</span>
                <span class="stat-label">Materi Pelajaran</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $books }}</span>
                <span class="stat-label">Buku Perpustakaan</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $categories }}</span>
                <span class="stat-label">Kategori Buku</span>
            </div>
        </div>

        <section class="panel" style="margin-top:1.5rem;">
            <div class="panel-head" style="margin-bottom:1rem;">
                <div>
                    <p class="page-meta">Koleksi Buku Terbaru</p>
                    <h2 class="panel-title" style="font-size:1.35rem;">Semua koleksi buku di perpustakaan</h2>
                    <p class="panel-copy">Daftar buku yang tersedia di perpustakaan, termasuk buku eBook, siap dipantau dari halaman utama.</p>
                </div>
            </div>

            @if($latestBooks->isEmpty())
                <p class="panel-copy">Belum ada buku yang ditambahkan.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestBooks as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->category->name ?? '-' }}</td>
                                    <td>{{ $book->type === 'ebook' ? 'eBook' : 'Fisik' }}</td>
                                    <td><span class="badge badge-{{ $book->status }}">{{ ucfirst($book->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="panel" style="padding:1rem; margin-top:1.5rem;">
            <div class="button-group">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Kelola Siswa</a>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Kelola Guru</a>
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Kelola Mapel</a>
                <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Kehadiran</a>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Nilai</a>
                <a href="{{ route('extracurriculars.index') }}" class="btn btn-secondary">Ekskul</a>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Materi</a>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Perpustakaan</a>
            </div>
        </div>
    </section>
@endsection
