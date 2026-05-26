@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Data Guru</p>
                <h1 class="panel-title">Daftar Guru</h1>
                <p class="panel-copy">Pantau guru pengajar yang bertugas di setiap mata pelajaran.</p>
            </div>
            <a href="{{ route('teachers.create') }}" class="btn btn-primary">Tambah Guru</a>
        </div>

        @if($teachers->isEmpty())
            <p class="panel-copy">Belum ada guru terdaftar. Tambahkan data guru terlebih dahulu.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Mata Pelajaran</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $teacher->name }}</td>
                                <td>{{ $teacher->subject_name ?: '-' }}</td>
                                <td>{{ $teacher->email ?: '-' }}</td>
                                <td>{{ $teacher->phone ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display:inline">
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
