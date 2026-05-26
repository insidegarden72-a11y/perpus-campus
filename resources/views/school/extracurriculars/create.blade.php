@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Ekstrakurikuler</p>
                <h1 class="panel-title">Tambah Kegiatan Ekskul</h1>
            </div>
        </div>

        <form action="{{ route('extracurriculars.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-field">
                <label for="name">Nama Ekstrakurikuler</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-field">
                <label for="coach">Pembina</label>
                <input type="text" name="coach" id="coach" value="{{ old('coach') }}">
            </div>
            <div class="form-field">
                <label for="schedule">Jadwal</label>
                <input type="text" name="schedule" id="schedule" value="{{ old('schedule') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Ekskul</button>
                <a href="{{ route('extracurriculars.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
