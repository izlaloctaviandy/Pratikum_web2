@extends('layout.app')

@section('content')
    <div class="mt-3 glass-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <p class="page-title mb-1">Post</p>
                <h3 class="mb-0">Edit Post</h3>
            </div>
            <a href="{{ route('posts.index') }}" class="btn btn-soft">
                Kembali ke Daftar
            </a>
        </div>

        <form action="{{ route('posts.update', $post->id) }}" method="post">
            @csrf

            <div class="form-group mb-3">
                <label for="title" class="form-label">Judul Post</label>
                <input type="text"
                       name="title"
                       id="title"
                       class="form-control"
                       value="{{ old('title', $post->title) }}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="body" class="form-label">Isi Post</label>
                <textarea name="body"
                          id="body"
                          rows="5"
                          class="form-control">{{ old('body', $post->body) }}</textarea>
                @error('body')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Post
            </button>
        </form>
    </div>
@endsection
