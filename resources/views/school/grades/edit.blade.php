@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Nilai</p>
                <h1 class="panel-title">Perbarui Rekam Nilai</h1>
            </div>
        </div>

        <form action="{{ route('grades.update', $grade) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="student_id">Siswa</label>
                <select name="student_id" id="student_id" required>
                    <option value="">Pilih siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id', $grade->student_id) == $student->id)>{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="subject_id">Mata Pelajaran</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', $grade->subject_id) == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="type">Tipe Nilai</label>
                <input type="text" name="type" id="type" value="{{ old('type', $grade->type) }}" required>
            </div>
            <div class="form-field">
                <label for="score">Nilai</label>
                <input type="number" name="score" id="score" value="{{ old('score', $grade->score) }}" required step="0.1" min="0" max="100">
            </div>
            <div class="form-field">
                <label for="note">Catatan</label>
                <input type="text" name="note" id="note" value="{{ old('note', $grade->note) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Nilai</button>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
