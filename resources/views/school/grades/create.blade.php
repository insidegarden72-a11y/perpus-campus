@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Nilai</p>
                <h1 class="panel-title">Tambah Nilai Siswa</h1>
            </div>
        </div>

        <form action="{{ route('grades.store') }}" method="POST" class="form-grid">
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
                <label for="type">Tipe Nilai</label>
                <input type="text" name="type" id="type" value="{{ old('type') }}" placeholder="Contoh: Ulangan Harian" required>
            </div>
            <div class="form-field">
                <label for="score">Nilai</label>
                <input type="number" step="0.01" name="score" id="score" value="{{ old('score') }}" required>
            </div>
            <div class="form-field">
                <label for="note">Catatan</label>
                <input type="text" name="note" id="note" value="{{ old('note') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
