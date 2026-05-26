<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Perpustakaan') }}</title>
    <style>
        :root {
            color-scheme: dark;
            color: #e2e8f0;
            background-color: #020617;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --panel: rgba(15, 23, 42, 0.95);
            --surface: rgba(17, 24, 39, 0.92);
            --border: rgba(148, 163, 184, 0.16);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #8b5cf6;
            --accent-soft: rgba(139, 92, 246, 0.16);
            --success: #22c55e;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            background: radial-gradient(circle at top left, rgba(99, 102, 241, 0.18), transparent 22%),
                        radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.12), transparent 24%),
                        linear-gradient(180deg, #020617 0%, #07101f 100%);
            color: var(--text);
            scroll-behavior: smooth;
        }

        body {
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .site-header {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            max-width: 1160px;
            width: 100%;
            margin: 0 auto;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand-mark {
            width: 2rem;
            height: 2rem;
            border-radius: 0.85rem;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            display: grid;
            place-items: center;
            color: white;
            font-size: 0.95rem;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .nav-link {
            padding: 0.75rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid transparent;
            transition: all 0.2s ease;
            color: var(--text);
            font-weight: 600;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(148, 163, 184, 0.24);
            color: white;
        }

        .main-content {
            max-width: 1160px;
            width: 100%;
            margin: 0 auto;
            padding: 0 1.25rem 3rem;
            flex: 1;
        }

        .flash {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: 1.1rem;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #d1fae5;
        }

        .error-box {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: 1.1rem;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.24);
            color: #fecaca;
        }

        .panel {
            border: 1px solid var(--border);
            border-radius: 1.5rem;
            background: var(--surface);
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.18);
            backdrop-filter: blur(18px);
            padding: 1.75rem;
            margin-bottom: 1.75rem;
        }

        .panel-head {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .panel-title {
            margin: 0;
            font-size: clamp(1.55rem, 2vw, 2.75rem);
            line-height: 1.05;
            letter-spacing: -0.04em;
        }

        .panel-copy {
            margin: 0.75rem 0 0;
            color: var(--muted);
            max-width: 46rem;
        }

        .page-meta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .badge-available { background: rgba(34, 197, 94, 0.14); color: #a7f3d0; }
        .badge-borrowed { background: rgba(14, 165, 233, 0.14); color: #bae6fd; }

        .hero-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .stat-card {
            border-radius: 1.25rem;
            background: rgba(255, 255, 255, 0.04);
            padding: 1.3rem 1.45rem;
            border: 1px solid rgba(255,255,255,0.05);
            min-height: 9rem;
            display: grid;
            gap: 0.35rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.04em;
        }

        .stat-label {
            color: var(--muted);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.75rem;
        }

        th, td {
            padding: 1rem 1.2rem;
            text-align: left;
            white-space: nowrap;
        }

        thead th {
            color: var(--muted);
            font-size: 0.9rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        tbody tr {
            background: rgba(255, 255, 255, 0.04);
            border-radius: 1.25rem;
            border: 1px solid rgba(148, 163, 184, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 45px rgba(0, 0, 0, 0.15);
        }

        tbody tr td {
            border: none;
            color: #f8fafc;
            background: transparent;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.4rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            box-shadow: 0 16px 40px rgba(59, 130, 246, 0.16);
        }

        .btn-secondary {
            color: #cbd5e1;
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(148, 163, 184, 0.16);
        }

        .btn-danger {
            color: #fff;
            background: linear-gradient(135deg, #ef4444, #f97316);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .form-grid {
            display: grid;
            gap: 1.35rem;
        }

        .form-field {
            display: grid;
            gap: 0.5rem;
        }

        label {
            font-weight: 600;
            color: #cbd5e1;
        }

        input,
        select {
            width: 100%;
            padding: 1rem 1.1rem;
            border-radius: 1.05rem;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(255, 255, 255, 0.05);
            color: #f8fafc;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        select:focus {
            border-color: rgba(59, 130, 246, 0.7);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .form-help {
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 900px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }
            .panel-head {
                flex-direction: column;
                align-items: flex-start;
            }
            .nav-links {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .site-header,
            .main-content {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            thead th,
            th,
            td {
                padding: 0.9rem 0.95rem;
            }
        }
    </style>
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">@yield('brand-mark', 'S')</span>
            <span>@yield('brand-title', 'Sekolah')</span>
        </a>
        <nav class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('students.index') }}" class="nav-link">Siswa</a>
            <a href="{{ route('teachers.index') }}" class="nav-link">Guru</a>
            <a href="{{ route('subjects.index') }}" class="nav-link">Mapel</a>
            <a href="{{ route('grades.index') }}" class="nav-link">Nilai</a>
            <a href="{{ route('attendances.index') }}" class="nav-link">Kehadiran</a>
            <a href="{{ route('materials.index') }}" class="nav-link">Materi</a>
            <a href="{{ route('extracurriculars.index') }}" class="nav-link">Ekskul</a>
            <a href="{{ route('books.index') }}" class="nav-link">Perpustakaan</a>
        </nav>
    </header>
    <main class="main-content">
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="error-box">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
