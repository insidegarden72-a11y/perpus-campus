@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Kehadiran</p>
                <h1 class="panel-title">Perbarui Rekam Kehadiran</h1>
            </div>
        </div>

        <form action="{{ route('attendances.update', $attendance) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="student_id">Siswa</label>
                <select name="student_id" id="student_id" required>
                    <option value="">Pilih siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id', $attendance->student_id) == $student->id)>{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="subject_id">Mata Pelajaran</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', $attendance->subject_id) == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="date">Tanggal</label>
                <input type="date" name="date" id="date" value="{{ old('date', $attendance->date) }}" required>
            </div>
            <div class="form-field">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="hadir" @selected(old('status', $attendance->status) == 'hadir')>Hadir</option>
                    <option value="izin" @selected(old('status', $attendance->status) == 'izin')>Izin</option>
                    <option value="sakit" @selected(old('status', $attendance->status) == 'sakit')>Sakit</option>
                    <option value="alfa" @selected(old('status', $attendance->status) == 'alfa')>Alfa</option>
                </select>
            </div>
            <div class="form-field">
                <label for="note">Catatan</label>
                <input type="text" name="note" id="note" value="{{ old('note', $attendance->note) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Kehadiran</button>
                <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
