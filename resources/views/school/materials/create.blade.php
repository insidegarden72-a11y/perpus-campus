@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Materi</p>
                <h1 class="panel-title">Tambah Materi Pelajaran</h1>
            </div>
        </div>

        <form action="{{ route('materials.store') }}" method="POST" class="form-grid">
            @csrf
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
                <label for="title">Judul Materi</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-field">
                <label for="content">Konten Materi</label>
                <input type="text" name="content" id="content" value="{{ old('content') }}">
            </div>
            <div class="form-field">
                <label for="published_at">Tanggal Publikasi</label>
                <input type="date" name="published_at" id="published_at" value="{{ old('published_at') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Materi</button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
