@extends('layout.app')

@section('content')
    <div class="mt-3">

        @if (session('success'))
            <div class="alert alert-success glass-plain">
                {{ session('success') }}
            </div>
        @endif

        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <p class="page-title mb-1">Dashboard</p>
                    <h3 class="mb-2">Halo, {{ session('nama') ?? session('username') }} 👋</h3>
                    <p class="text-muted mb-2">
                        Selamat datang di halaman dashboard. Di sini kamu bisa melihat ringkasan akunmu.
                    </p>
                    <ul class="small text-muted mb-0">
                        <li>Email: <strong>{{ session('email') ?? '-' }}</strong></li>
                        <li>Username: <strong>{{ session('username') ?? '-' }}</strong></li>
                        <li>Total post: <strong>{{ $totalPosts ?? 0 }}</strong></li>
                    </ul>
                </div>
                <div>
                    <a href="{{ route('posts.index') }}" class="btn btn-success">
                        Kelola Post
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
