<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // TAMPILKAN FORM LOGIN (profile.blade.php)
    public function showLoginForm()
    {
        return view('profile'); // resources/views/profile.blade.php
    }

    // TAMPILKAN FORM REGISTER (register.blade.php)
    public function showRegisterForm()
    {
        return view('register'); // resources/views/register.blade.php
    }

    // PROSES SIMPAN DATA REGISTER
    public function registerStore(Request $request)
    {
        // validasi input
        $request->validate([
            'nama'     => 'required',
            'email'    => 'nullable|email',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:4',
        ]);

        // simpan ke tabel users
        DB::table('users')->insert([
            'nama'           => $request->nama,
            'email'          => $request->email,
            'username'       => $request->username,
            'password'       => Hash::make($request->password),
            'remember_token' => null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // kembali ke form login dengan pesan sukses
        return redirect()
            ->route('login.form')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // cari user berdasarkan username
        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        // jika user tidak ada atau password salah
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'login' => 'Username atau password salah.',
            ])->onlyInput('username');
        }

        // simpan data ke session
        $request->session()->put('user_id', $user->id);
        $request->session()->put('username', $user->username);
        $request->session()->put('nama', $user->nama);
        $request->session()->put('email', $user->email);

        return redirect()->route('dashboard');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect()
            ->route('login.form')
            ->with('success', 'Anda telah logout.');
    }
}
