@extends('layouts.app')

@section('content')
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Detail Materi</h4>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Admin</a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.materi.index') }}"
                                    class="text-muted">Materi</a></li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">{{ $materi->title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <!-- Alert Draft -->
        @if ($materi->status === 'draft')
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-circle me-2"></i>
                Materi ini masih berstatus <strong>Draft</strong> dan belum dipublikasikan.
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <!-- Gambar -->
                @if ($materi->thumbnail)
                    <!-- Gambar Utama -->
                    <img src="{{ asset('storage/' . $materi->thumbnail) }}" alt="{{ $materi->title }}"
                        class="img-fluid rounded-3 mb-4 w-100"
                        style="max-height: 350px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal"
                        data-bs-target="#imageModal">

                    <!-- Modal Preview -->
                    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-transparent border-0">
                                <div class="modal-body p-0">
                                    <img src="{{ asset('storage/' . $materi->thumbnail) }}" alt="{{ $materi->title }}"
                                        class="img-fluid rounded-3 w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


                <!-- Judul -->
                <h3 class="fw-bold mb-2">{{ $materi->title }}</h3>

                <!-- Penulis -->
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ $materi->user->profile_photo ? asset('storage/' . $materi->user->profile_photo) : 'https://i.pravatar.cc/40' }}"
                        alt="Penulis" class="rounded-circle me-2" width="40" height="40">
                    <div>
                        <h6 class="mb-0 fw-semibold">{{ $materi->user->name ?? 'Admin' }}</h6>
                        <small class="text-muted">Status: {{ ucfirst($materi->status) }}</small>
                    </div>
                </div>

                <!-- Deskripsi -->
                <p class="text-muted">{{ $materi->description }}</p>

                <hr>
                <!-- Konten -->
@php
    $content = $materi->content;
    // Ubah baris baru menjadi <br>
    $content = nl2br(e($content));
    // Deteksi link otomatis
   $content = preg_replace_callback(
        '/\b((https?:\/\/|www\.)[^\s<]+)/i',
        function ($matches) {
            $url = $matches[1];
            $href = str_starts_with($url, 'http') ? $url : "http://$url";
            return '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $url . '</a>';
        },
        $content
    );
@endphp

<div class="content mb-4">
    {!! $content !!}
</div>

                {{-- <!-- Konten -->
                <div class="content mb-4">
                    {!! nl2br(e($materi->content)) !!}
                </div> --}}

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.materi.edit', $materi->id) }}" class="btn btn-warning me-2 rounded-3">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger rounded-3" data-bs-toggle="modal"
                        data-bs-target="#confirmDeleteModal">
                        <i class="fas fa-trash-alt me-1"></i> Hapus
                    </button>
                </div>

                {{-- alertsucceskomentardihapus --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif


                <!-- 🗨️ Bagian Komentar -->
                <h5 class="fw-bold mt-4 mb-3">Komentar</h5>


                <!-- Form tambah komentar -->
                <form action="{{ route('comments.store') }}" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="commentable_id" value="{{ $materi->id }}">
                    <input type="hidden" name="commentable_type" value="App\Models\Materi">

                    <div class="mb-3">
                        <textarea name="content" class="form-control" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-3">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Komentar
                    </button>
                </form>

                <!-- Daftar komentar -->
                @forelse($materi->comments as $comment)
                    <div class="border rounded-3 p-3 mb-3 bg-light">
                        <div class="d-flex align-items-center mb-2">
                           @php
    $name = $comment->user->name;
    $initials = collect(explode(' ', $name))->map(fn($w) => mb_substr($w, 0, 1))->join('');
@endphp

@if ($comment->user->profile_photo)
    <img src="{{ asset('storage/' . $comment->user->profile_photo) }}"
         alt="{{ $comment->user->name }}"
         class="rounded-circle me-2"
         width="35" height="35" style="object-fit: cover;">
@else
    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
         style="width: 35px; height: 35px; background: #4a5568; color: #fff; font-weight: bold; font-size: 14px;">
        {{ $initials }}
    </div>
@endif

                            <div>
                                <strong>{{ $comment->user->name }}</strong>
                                <small class="text-muted d-block">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <!-- Tombol hapus komentar -->
                        @if (Auth::id() === $comment->user_id || Auth::user()->role === 'admin')
                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
                        <p class="mb-2">{{ $comment->content }}</p>

                        <!-- Balasan komentar -->
                        @foreach ($comment->replies as $reply)
                            <div class="ms-5 mt-3 p-3 border-start">
                                <div class="d-flex align-items-center mb-2">
                                   @php
    $name = $reply->user->name;
    $initials = collect(explode(' ', $name))->map(fn($w) => mb_substr($w, 0, 1))->join('');
@endphp

@if ($reply->user->profile_photo)
    <img src="{{ asset('storage/' . $reply->user->profile_photo) }}"
         alt="{{ $reply->user->name }}"
         class="rounded-circle me-2"
         width="30" height="30" style="object-fit: cover;">
@else
    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
         style="width: 30px; height: 30px; background: #4a5568; color: #fff; font-weight: bold; font-size: 12px;">
        {{ $initials }}
    </div>
@endif

                                        <strong>{{ $reply->user->name }}</strong>
                                        <small
                                            class="text-muted d-block">{{ $reply->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @if (Auth::id() === $reply->user_id || Auth::user()->role === 'admin')
                                    <form action="{{ route('comments.destroy', $reply->id) }}" method="POST"
                                        class="d-inline ms-3"
                                        onsubmit="return confirm('Yakin ingin menghapus balasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                                <p class="mb-2">{{ $reply->content }}</p>
                            </div>
                        @endforeach

                        <!-- Form balasan -->
                        <form action="{{ route('comments.store') }}" method="POST" class="ms-5 mt-2">
                            @csrf
                            <input type="hidden" name="commentable_id" value="{{ $materi->id }}">
                            <input type="hidden" name="commentable_type" value="App\Models\Materi">
                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                            <textarea name="content" class="form-control form-control-sm mb-2" rows="2" placeholder="Balas komentar..."></textarea>
                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Balas</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse

                <!-- Tombol kembali -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.materi.index') : route('author.materi.index') }}"
                        class="btn btn-secondary rounded-3">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold" id="confirmDeleteLabel">Konfirmasi Penghapusan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-exclamation-triangle text-danger fs-2 mb-3"></i>
                    <p class="mb-0">
                        Apakah kamu yakin ingin menghapus materi ini?<br>
                        <span class="text-muted">Tindakan ini tidak dapat dibatalkan.</span>
                    </p>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>

                    <!-- Form hapus -->
                    <form action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-3">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
