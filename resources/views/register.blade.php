@extends('layout.app')

@section('content')
    <div class="glass-card p-4 p-md-5 mt-3">
        <div class="row">
            <div class="col-md-6 border-end d-none d-md-flex flex-column justify-content-center">
                <p class="page-title mb-2">Create account</p>
                <h3 class="mb-3">Buat akun baru ✨</h3>
                <p class="text-muted">
                    Lengkapi form di samping untuk membuat akun dan mulai mengelola post Anda.
                </p>
                <p class="small text-muted mt-3">
                    Data disimpan di database <code>pratikum_web</code> pada tabel <code>users</code>.
                </p>
            </div>

            <div class="col-md-6">
                <h5 class="mb-3 d-md-none">Register User</h5>

                <form action="{{ route('registerStore') }}" method="post">
                    @csrf

                    <div class="form-group mt-2">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}">
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mt-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mt-2">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}">
                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mt-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="small text-muted">
                            Sudah punya akun?
                            <a href="{{ route('login.form') }}">Login sekarang</a>
                        </span>
                        <button type="submit" class="btn btn-primary ms-2">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
