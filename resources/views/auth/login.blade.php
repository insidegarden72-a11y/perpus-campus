@extends('layouts.app')

@section('brand-title', 'Sekolah')

@section('content')
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted || window.performance && window.performance.navigation.type === 2) {
                window.location.reload();
            }
        });
    </script>

    <section class="panel" style="max-width: 34rem; margin: 3rem auto 0;">
        <div class="panel-head" style="margin-bottom: 1.25rem;">
            <div>
                <p class="page-meta">Akses Sistem</p>
                <h1 class="panel-title" style="font-size: 2rem;">Login</h1>
                <p class="panel-copy">Masuk ke dashboard sistem untuk mengelola data sekolah, guru, siswa, dan perpustakaan.</p>
            </div>
        </div>

        <form action="{{ route('login') }}" method="POST" class="form-grid" autocomplete="off">
            @csrf

            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" autocomplete="username" required>
            </div>

            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="current-password" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">Masuk</button>
                <a href="{{ route('admin.login') }}" class="btn btn-secondary">Login Admin</a>
            </div>
        </form>
    </section>
@endsection