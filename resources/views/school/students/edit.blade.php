@extends('layouts.app')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <p class="page-meta">Edit Siswa</p>
                <h1 class="panel-title">Perbarui Data Siswa</h1>
            </div>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="nis">NIS</label>
                <input type="text" name="nis" id="nis" value="{{ old('nis', $student->nis) }}" required>
            </div>
            <div class="form-field">
                <label for="name">Nama Siswa</label>
                <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" required>
            </div>
            <div class="form-field">
                <label for="klass">Kelas</label>
                <input type="text" name="klass" id="klass" value="{{ old('klass', $student->klass) }}">
            </div>
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}">
            </div>
            <div class="form-field">
                <label for="phone">Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone) }}">
            </div>
            <div class="button-group">
                <button type="submit" class="btn btn-primary">Perbarui Siswa</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </section>
@endsection
