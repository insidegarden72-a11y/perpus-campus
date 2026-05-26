@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Mata Pelajaran</p>
                <h1 class="panel-title">Tambah Mapel Baru</h1>
            </div>
        </div>

        <form action="{{ route('subjects.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-field">
                <label for="name">Nama Mata Pelajaran</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-field">
                <label for="teacher_id">Guru Pengajar</label>
                <select name="teacher_id" id="teacher_id">
                    <option value="">Pilih guru (opsional)</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="description">Deskripsi</label>
                <input type="text" name="description" id="description" value="{{ old('description') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Mapel</button>
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
