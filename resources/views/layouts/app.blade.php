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
        .badge-secondary { background: rgba(255, 255, 255, 0.08); color: #e2e8f0; }

        .book-grid {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .book-card {
            border-radius: 1.35rem;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.14);
            background: rgba(255, 255, 255, 0.035);
            box-shadow: 0 20px 50px rgba(2, 6, 23, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 26px 60px rgba(2, 6, 23, 0.25);
        }

        .book-cover {
            aspect-ratio: 3 / 4;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.28), rgba(59, 130, 246, 0.24));
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .book-cover-placeholder {
            padding: 1.25rem;
            text-align: center;
            font-size: 1rem;
            font-weight: 700;
            color: white;
        }

        .book-card-body {
            display: grid;
            gap: 0.7rem;
            padding: 1.1rem 1.1rem 1.2rem;
        }

        .book-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
        }

        .book-card h3 {
            margin: 0;
            font-size: 1.08rem;
            line-height: 1.35;
        }

        .book-meta,
        .book-description {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .book-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-top: 0.15rem;
        }

        .btn-small {
            padding: 0.7rem 0.95rem;
            font-size: 0.9rem;
        }

        .preview-modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: grid;
            place-items: center;
            padding: 1rem;
        }

        .preview-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(2, 6, 23, 0.8);
            backdrop-filter: blur(6px);
        }

        .preview-modal-content {
            position: relative;
            width: min(1100px, 100%);
            height: min(85vh, 900px);
            border-radius: 1.4rem;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: #020617;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.36);
            display: grid;
            grid-template-rows: auto 1fr;
        }

        .preview-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 1rem 1.1rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(255, 255, 255, 0.04);
        }

        .preview-modal-header h3 {
            margin: 0;
            font-size: 1rem;
        }

        .preview-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .preview-close {
            border: 0;
            width: 2.15rem;
            height: 2.15rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .preview-modal-body {
            height: 100%;
            background: #0f172a;
        }

        #bookPreviewFrame {
            width: 100%;
            height: 100%;
            border: 0;
            background: white;
        }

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
        .hero-highlights {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-top: 1.5rem;
        }

        .highlight-card {
            padding: 1.25rem;
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.14);
            display: grid;
            gap: 0.75rem;
        }

        .highlight-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            display: grid;
            place-items: center;
            background: rgba(59, 130, 246, 0.16);
            font-size: 1.35rem;
        }

        .highlight-card h3 {
            margin: 0;
            font-size: 1.05rem;
        }

        .highlight-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .search-box {
            display: grid;
            gap: 1rem;
            padding: 1.25rem;
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }

        .filter-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 1rem;
        }

        .filter-row .form-field {
            margin-bottom: 0;
        }

        .search-box .form-field label {
            margin-bottom: 0.5rem;
            display: block;
        }

        .search-box .form-field select,
        .search-box .form-field input {
            min-width: 0;
        }

        .pagination-wrapper {
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0;
            list-style: none;
        }

        .pagination li {
            margin: 0;
        }

        .pagination li a,
        .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            padding: 0.75rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(148, 163, 184, 0.14);
            color: #e2e8f0;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination li.active span,
        .pagination li a:hover {
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            border-color: rgba(139, 92, 246, 0.4);
            color: white;
        }

        @media (max-width: 720px) {
            .filter-row {
                grid-template-columns: 1fr;
            }
        }

        .ai-note {
            border-radius: 1rem;
            padding: 1rem 1.1rem;
            background: rgba(139, 92, 246, 0.12);
            color: #e9d5ff;
            border: 1px solid rgba(139, 92, 246, 0.22);
        }

        .collection-summary {
            margin-top: 1.25rem;
            padding: 1.35rem 1.6rem;
            border-radius: 1.5rem;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.18), rgba(139, 92, 246, 0.14));
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .collection-summary h2 {
            margin: 0;
            font-size: 1.45rem;
        }

        .collection-summary .category-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.7rem;
            margin-top: 1rem;
        }

        .category-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 600;
        }

        .featured-panel {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        .featured-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .featured-card {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 1rem;
            padding: 1.2rem;
            border-radius: 1.35rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(148, 163, 184, 0.14);
        }

        .featured-cover {
            border-radius: 1.25rem;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.05);
            display: grid;
            place-items: center;
        }

        .featured-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .featured-content {
            display: grid;
            gap: 0.55rem;
            align-content: center;
        }

        .featured-content h3 {
            margin: 0;
            font-size: 1.05rem;
        }

        .featured-content p {
            margin: 0;
            color: var(--muted);
        }

        .featured-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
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

        input[type="file"] {
            padding: 0.85rem 0.95rem;
            background: rgba(255, 255, 255, 0.03);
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
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link">Logout</button>
            </form>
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
