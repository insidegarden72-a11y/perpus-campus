@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Guru</p>
                <h1 class="panel-title">Perbarui Data Guru</h1>
            </div>
        </div>

        <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="name">Nama Guru</label>
                <input type="text" name="name" id="name" value="{{ old('name', $teacher->name) }}" required>
            </div>
            <div class="form-field">
                <label for="subject_name">Mata Pelajaran</label>
                <input type="text" name="subject_name" id="subject_name" value="{{ old('subject_name', $teacher->subject_name) }}">
            </div>
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $teacher->email) }}">
            </div>
            <div class="form-field">
                <label for="phone">Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $teacher->phone) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Guru</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
