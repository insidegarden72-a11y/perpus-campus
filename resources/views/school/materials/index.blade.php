@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Materi Pelajaran</p>
                <h1 class="panel-title">Daftar Materi</h1>
                <p class="panel-copy">Kelola materi ajar untuk setiap mata pelajaran.</p>
            </div>
            <a href="{{ route('materials.create') }}" class="btn btn-primary">Tambah Materi</a>
        </div>

        @if($materials->isEmpty())
            <p class="panel-copy">Belum ada materi pelajaran. Tambahkan materi baru agar pelajaran lebih terstruktur.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Mata Pelajaran</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materials as $material)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $material->title }}</td>
                                <td>{{ $material->subject?->name ?: '-' }}</td>
                                <td>{{ optional($material->published_at)->format('Y-m-d') ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('materials.edit', $material) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('materials.destroy', $material) }}" method="POST" style="display:inline">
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
