@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Ekstrakurikuler</p>
                <h1 class="panel-title">Daftar Ekstrakurikuler</h1>
                <p class="panel-copy">Tambah dan kelola kegiatan ekstrakurikuler sekolah.</p>
            </div>
            <a href="{{ route('extracurriculars.create') }}" class="btn btn-primary">Tambah Ekskul</a>
        </div>

        @if($clubs->isEmpty())
            <p class="panel-copy">Belum ada ekstrakurikuler. Tambahkan kegiatan sekolah baru.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Ekskul</th>
                            <th>Pembina</th>
                            <th>Jadwal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clubs as $club)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $club->name }}</td>
                                <td>{{ $club->coach ?: '-' }}</td>
                                <td>{{ $club->schedule ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('extracurriculars.edit', $club) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('extracurriculars.destroy', $club) }}" method="POST" style="display:inline">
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
