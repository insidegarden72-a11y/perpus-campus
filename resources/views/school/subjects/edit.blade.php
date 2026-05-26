@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Mapel</p>
                <h1 class="panel-title">Perbarui Mata Pelajaran</h1>
            </div>
        </div>

        <form action="{{ route('subjects.update', $subject) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="name">Nama Mapel</label>
                <input type="text" name="name" id="name" value="{{ old('name', $subject->name) }}" required>
            </div>
            <div class="form-field">
                <label for="teacher_id">Guru Pengajar</label>
                <select name="teacher_id" id="teacher_id">
                    <option value="">Pilih guru (opsional)</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id) == $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="description">Deskripsi</label>
                <input type="text" name="description" id="description" value="{{ old('description', $subject->description) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Mapel</button>
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
