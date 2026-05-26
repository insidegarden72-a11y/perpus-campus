@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Nilai Siswa</p>
                <h1 class="panel-title">Rekap Nilai</h1>
                <p class="panel-copy">Catat nilai tugas, ulangan, dan ujian siswa per mata pelajaran.</p>
            </div>
            <a href="{{ route('grades.create') }}" class="btn btn-primary">Tambah Nilai</a>
        </div>

        @if($grades->isEmpty())
            <p class="panel-copy">Belum ada nilai siswa. Tambahkan nilai untuk memantau perkembangan akademik.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Mapel</th>
                            <th>Tipe</th>
                            <th>Nilai</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $grade)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $grade->student?->name ?: '-' }}</td>
                                <td>{{ $grade->subject?->name ?: '-' }}</td>
                                <td>{{ $grade->type }}</td>
                                <td>{{ $grade->score }}</td>
                                <td>{{ $grade->note ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('grades.edit', $grade) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('grades.destroy', $grade) }}" method="POST" style="display:inline">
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
