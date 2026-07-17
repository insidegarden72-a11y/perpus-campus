@extends('layouts.app')

@section('brand-title', 'Admin')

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
                <p class="page-meta">Akses Admin</p>
                <h1 class="panel-title" style="font-size: 2rem;">Admin Login</h1>
                <p class="panel-copy">Masuk dengan akun admin untuk mengelola semua data pada sistem sekolah.</p>
            </div>
        </div>

        <form action="{{ route('admin.login') }}" method="POST" class="form-grid" autocomplete="off">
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
                <button type="submit" class="btn btn-primary">Masuk Admin</button>
                <a href="{{ route('login') }}" class="btn btn-secondary">Login Umum</a>
            </div>
        </form>
    </section>
@endsection