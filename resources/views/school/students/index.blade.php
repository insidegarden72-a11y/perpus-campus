@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Data Siswa</p>
                <h1 class="panel-title">Daftar Siswa</h1>
                <p class="panel-copy">Lihat dan kelola data siswa sekolah secara lengkap.</p>
            </div>
            <a href="{{ route('students.create') }}" class="btn btn-primary">Tambah Siswa</a>
        </div>

        @if($students->isEmpty())
            <p class="panel-copy">Belum ada siswa terdaftar. Tambahkan data siswa untuk memulai.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->nis }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->klass ?: '-' }}</td>
                                <td>{{ $student->email ?: '-' }}</td>
                                <td>{{ $student->phone ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline">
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
