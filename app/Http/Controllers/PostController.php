<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    // LIST SEMUA POST MILIK USER LOGIN
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        $posts = DB::table('posts')
            ->where('user_id', session('user_id'))
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $posts->count();

        return view('posts.index', compact('posts', 'total'));
    }

    // FORM CREATE
    public function create()
    {
        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        return view('posts.create');
    }

    // SIMPAN POST BARU
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ], [
            'title.required' => 'Judul wajib diisi.',
            'body.required'  => 'Isi post wajib diisi.',
        ]);

        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        DB::table('posts')->insert([
            'user_id'    => session('user_id'),
            'title'      => $request->title,
            'body'       => $request->body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post baru berhasil dibuat.');
    }

    // FORM EDIT
    public function edit($id)
    {
        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        $post = DB::table('posts')
            ->where('id', $id)
            ->where('user_id', session('user_id'))
            ->first();

        if (!$post) {
            return redirect()
                ->route('posts.index')
                ->withErrors(['post' => 'Post tidak ditemukan.']);
        }

        return view('posts.edit', compact('post'));
    }

    // PROSES UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ]);

        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        DB::table('posts')
            ->where('id', $id)
            ->where('user_id', session('user_id'))
            ->update([
                'title'      => $request->title,
                'body'       => $request->body,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post berhasil diupdate.');
    }

    // HAPUS POST
    public function destroy($id)
    {
        if (!session()->has('user_id')) {
            return redirect()
                ->route('login.form')
                ->withErrors(['login' => 'Silakan login terlebih dahulu.']);
        }

        DB::table('posts')
            ->where('id', $id)
            ->where('user_id', session('user_id'))
            ->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post berhasil dihapus.');
    }
}
