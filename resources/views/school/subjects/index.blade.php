@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Mata Pelajaran</p>
                <h1 class="panel-title">Daftar Mata Pelajaran</h1>
                <p class="panel-copy">Kelola daftar pelajaran yang diajarkan di sekolah.</p>
            </div>
            <a href="{{ route('subjects.create') }}" class="btn btn-primary">Tambah Mapel</a>
        </div>

        @if($subjects->isEmpty())
            <p class="panel-copy">Belum ada mata pelajaran. Tambahkan pelajaran yang diajarkan di sekolah.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Mapel</th>
                            <th>Guru Pengajar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subject)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>{{ $subject->teacher?->name ?: '-' }}</td>
                                <td>{{ $subject->description ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline">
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
