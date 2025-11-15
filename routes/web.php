<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;

// FORM LOGIN (ROOT)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.form');

// PROSES LOGIN
Route::post('/login', [AuthController::class, 'login'])->name('login');

// FORM REGISTER
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

// PROSES SIMPAN REGISTER
Route::post('/register', [AuthController::class, 'registerStore'])->name('registerStore');

// HALAMAN DASHBOARD (HANYA USER LOGIN)
Route::get('/dashboard', function () {
    if (!session()->has('user_id')) {
        return redirect()
            ->route('login.form')
            ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
    }

    // hitung total post milik user yang login
    $totalPosts = DB::table('posts')
        ->where('user_id', session('user_id'))
        ->count();

    return view('dashboard', compact('totalPosts'));
})->name('dashboard');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// HALAMAN DAFTAR POST
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// FORM CREATE POST
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

// PROSES SIMPAN POST BARU
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// FORM EDIT POST
Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');

// PROSES UPDATE POST
Route::post('/posts/{id}', [PostController::class, 'update'])->name('posts.update');

// PROSES HAPUS POST
Route::post('/posts/{id}/delete', [PostController::class, 'destroy'])->name('posts.destroy');