@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Tambah Siswa</p>
                <h1 class="panel-title">Tambah Data Siswa Baru</h1>
                <p class="panel-copy">Masukkan informasi siswa agar data kelas dapat terkelola dengan baik.</p>
            </div>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-field">
                <label for="nis">NIS</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required>
            </div>
            <div class="form-field">
                <label for="name">Nama Siswa</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-field">
                <label for="klass">Kelas</label>
                <input type="text" name="klass" id="klass" value="{{ old('klass') }}">
            </div>
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
            </div>
            <div class="form-field">
                <label for="phone">Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Simpan Siswa</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
