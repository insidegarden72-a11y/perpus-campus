@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Kehadiran</p>
                <h1 class="panel-title">Tambah Data Kehadiran</h1>
            </div>
        </div>

        <form action="{{ route('attendances.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-field">
                <label for="student_id">Siswa</label>
                <select name="student_id" id="student_id" required>
                    <option value="">Pilih siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="subject_id">Mata Pelajaran</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="date">Tanggal</label>
                <input type="date" name="date" id="date" value="{{ old('date') }}" required>
            </div>
            <div class="form-field">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="hadir" @selected(old('status') == 'hadir')>Hadir</option>
                    <option value="izin" @selected(old('status') == 'izin')>Izin</option>
                    <option value="sakit" @selected(old('status') == 'sakit')>Sakit</option>
                    <option value="alfa" @selected(old('status') == 'alfa')>Alfa</option>
                </select>
            </div>
            <div class="form-field">
                <label for="note">Catatan</label>
                <input type="text" name="note" id="note" value="{{ old('note') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Kehadiran</button>
                <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
