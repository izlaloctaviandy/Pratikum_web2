@extends('layout.app')

@section('content')
    <div class="mt-3 glass-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <p class="page-title mb-1">Post</p>
                <h3 class="mb-0">Daftar Post Anda</h3>
                <p class="text-muted small mb-0">Total post: <strong>{{ $total }}</strong></p>
            </div>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                + Create Post
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('post'))
            <div class="alert alert-danger">
                {{ $errors->first('post') }}
            </div>
        @endif

        @if ($posts->isEmpty())
            <p class="text-muted">Belum ada post. Klik <strong>+ Create Post</strong> untuk membuat post pertama.</p>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($posts as $post)
                    <div class="glass-plain p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">{{ $post->title }}</h5>
                                <p class="text-muted mb-2" style="font-size: 0.85rem;">
                                    Dibuat {{ \Carbon\Carbon::parse($post->created_at)->format('d-m-Y H:i') }}
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                {{-- Tombol Hapus yang membuka modal --}}
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal-{{ $post->id }}">
                                    Hapus
                                </button>
                            </div>
                        </div>
                        <p class="mb-0 mt-2">{{ $post->body }}</p>
                    </div>

                    {{-- MODAL KONFIRMASI HAPUS UNTUK POST INI --}}
                    <div class="modal fade" id="deleteModal-{{ $post->id }}" tabindex="-1"
                         aria-labelledby="deleteModalLabel-{{ $post->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel-{{ $post->id }}">
                                        Konfirmasi Hapus
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        Kamu yakin ingin menghapus post ini?
                                    </p>
                                    <p class="mb-1"><strong>Judul:</strong> {{ $post->title }}</p>
                                    <p class="text-muted small mb-0">
                                        Tindakan ini tidak bisa dibatalkan.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <a href="{{ route('posts.destroy', $post->id) }}" class="btn btn-danger">
                                        Ya, hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END MODAL --}}
                @endforeach
            </div>
        @endif

    </div>
@endsection
