<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Praktikum Web 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #4f46e5, #0f172a);
            color: #0f172a;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(148, 163, 184, 0.4);
        }

        .glass-plain {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.25);
        }

        .navbar-brand {
            letter-spacing: .04em;
            text-transform: uppercase;
            font-size: .9rem;
        }

        .badge-pill {
            border-radius: 999px;
            padding: .25rem .75rem;
            font-size: .75rem;
        }

        .page-title {
            font-weight: 600;
            letter-spacing: .03em;
            text-transform: uppercase;
            font-size: .8rem;
            color: #6b7280;
        }

        .footer-muted {
            font-size: .75rem;
            color: #9ca3af;
        }

        .nav-link.active {
            font-weight: 600;
            color: #111827 !important;
        }

        .bg-gradient-brand {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
        }

        .btn-soft {
            background: #e5e7eb;
            border-color: transparent;
        }

        .btn-soft:hover {
            background: #d1d5db;
        }
    </style>
</head>
<body>
<div class="app-shell">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent mt-2">
        <div class="container">
            <div class="glass-plain w-100 px-3 py-2 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <a class="navbar-brand text-primary-emphasis mb-0" href="{{ route('dashboard') }}">
                        PRAKTIKUM WEB 2
                    </a>
                    @if (session()->has('user_id'))
                        <ul class="navbar-nav flex-row gap-2 d-none d-md-flex">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                   href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}"
                                   href="{{ route('posts.index') }}">Post</a>
                            </li>
                        </ul>
                    @endif>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if (session()->has('user_id'))
                        <span class="badge bg-gradient-brand text-white badge-pill d-none d-md-inline">
                            {{ session('username') }}
                        </span>
                        <form action="{{ route('logout') }}" method="post" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login.form') }}" class="btn btn-sm btn-soft me-1">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main class="flex-grow-1 d-flex align-items-start justify-content-center mt-4">
        <div class="container" style="max-width: 960px;">
            @yield('content')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="py-3 mt-4">
        <div class="container text-center footer-muted">
            &copy; {{ date('Y') }} Izlal · Praktikum Web 2
        </div>
    </footer>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
