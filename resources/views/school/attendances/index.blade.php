@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Kehadiran</p>
                <h1 class="panel-title">Rekap Kehadiran Siswa</h1>
                <p class="panel-copy">Catat kehadiran harian siswa untuk setiap mata pelajaran.</p>
            </div>
            <a href="{{ route('attendances.create') }}" class="btn btn-primary">Tambah Kehadiran</a>
        </div>

        @if($attendances->isEmpty())
            <p class="panel-copy">Belum ada data kehadiran. Tambahkan rekaman kehadiran siswa.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $attendance->date }}</td>
                                <td>{{ $attendance->student?->name ?: '-' }}</td>
                                <td>{{ $attendance->subject?->name ?: '-' }}</td>
                                <td>{{ ucfirst($attendance->status) }}</td>
                                <td>{{ $attendance->note ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-secondary">Edit</a>
                                    <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" style="display:inline">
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
