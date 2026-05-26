@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Materi</p>
                <h1 class="panel-title">Perbarui Materi Pelajaran</h1>
            </div>
        </div>

        <form action="{{ route('materials.update', $material) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="subject_id">Mata Pelajaran</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">Pilih mata pelajaran</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', $material->subject_id) == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="title">Judul Materi</label>
                <input type="text" name="title" id="title" value="{{ old('title', $material->title) }}" required>
            </div>
            <div class="form-field">
                <label for="content">Konten Materi</label>
                <input type="text" name="content" id="content" value="{{ old('content', $material->content) }}">
            </div>
            <div class="form-field">
                <label for="published_at">Tanggal Publikasi</label>
                <input type="date" name="published_at" id="published_at" value="{{ old('published_at', optional($material->published_at)->format('Y-m-d')) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Materi</button>
                <a href="{{ route('materials.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
