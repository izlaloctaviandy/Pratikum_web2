@extends('layout.app')

@section('content')
    <div class="glass-card p-4 p-md-5 mt-3">
        <div class="row">
            <div class="col-md-6 border-end d-none d-md-flex flex-column justify-content-center">
                <p class="page-title mb-2">Authentication</p>
                <h3 class="mb-3">Selamat datang kembali 👋</h3>
                <p class="text-muted">
                    Silakan login untuk mengakses dashboard dan mengelola post Anda.
                </p>
                <ul class="text-muted small mt-3">
                    <li>Fitur login &amp; register</li>
                    <li>Dashboard dengan informasi user</li>
                    <li>Kelola post (tambah, edit, hapus)</li>
                </ul>
            </div>

            <div class="col-md-6">
                <h5 class="mb-3 d-md-none">Login User</h5>

                @if ($errors->has('login'))
                    <div class="alert alert-danger">
                        {{ $errors->first('login') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="post" class="mt-2">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text"
                               name="username"
                               id="username"
                               class="form-control"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label d-flex justify-content-between">
                            <span>Password</span>
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Masukkan password">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="small text-muted">
                            Belum punya akun?
                            <a href="{{ route('register') }}">Daftar di sini</a>
                        </span>
                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
