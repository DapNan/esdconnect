@extends('layouts.app')

@section('content')
    <div class="page-breadcrumb">
        <div class="row align-items-center">
            <div class="col-7 align-self-center">
                <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">
                    Detail ESD Dalam Kelas
                </h4>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('author.esd.index') }}" class="text-muted">ESD</a>
                            </li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">{{ $esd->title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="col-5 align-self-center text-end">
                <a href="{{ route('author.esd.index') }}" class="btn btn-secondary rounded-3 px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card shadow-sm border-0 rounded-4 mt-4">
            @if ($esd->thumbnail)
                <img src="{{ asset('storage/' . $esd->thumbnail) }}" alt="{{ $esd->title }}"
                    class="card-img-top rounded-top-4" style="max-height: 350px; object-fit: cover; cursor: pointer;"
                    onclick="showImageFull('{{ asset('storage/' . $esd->thumbnail) }}')">
            @endif

            <div class="card-body">
                {{-- Catatan jika status masih draft --}}
                @if ($esd->status === 'draft')
                    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            <strong>Perhatian:</strong> ESD ini masih berstatus <b>Draft</b> dan belum dipublikasikan.
                            Hanya kamu yang bisa melihatnya.
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $esd->title }}</h3>
                        <small class="text-muted">Status: {{ ucfirst($esd->status) }}</small>
                    </div>
                    @if (Auth::id() === $esd->user_id)
                        <div class="d-flex">
                            <a href="{{ route('author.esd.edit', $esd->id) }}" class="btn btn-warning rounded-3 px-3 me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('author.esd.destroy', $esd->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ESD ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger rounded-3 px-3">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                @if ($esd->description)
                    <p class="text-muted">{{ $esd->description }}</p>
                @endif

                
                     <!-- Konten -->
@php
    $content = $esd->content;
    // Ubah baris baru menjadi <br>
    $content = nl2br(e($content));
    // Deteksi link otomatis
// Gabungkan deteksi link jadi satu regex supaya tidak tumpang-tindih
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


                @if ($esd->foto_kegiatan)
                    <div class="mt-4">
                        <h5 class="fw-bold mb-3">Foto Kegiatan</h5>
                        <img src="{{ asset('storage/' . $esd->foto_kegiatan) }}" alt="Foto Kegiatan"
                            class="img-fluid rounded-3 shadow-sm"
                            style="max-height: 300px; object-fit: cover; cursor: pointer;"
                            onclick="showImageFull('{{ asset('storage/' . $esd->foto_kegiatan) }}')">
                    </div>
                @endif

                <hr class="my-4">

                <div class="row">
                    @if ($esd->link_modul)
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Link Modul</h6>
                            <a href="{{ $esd->link_modul }}" target="_blank"
                                class="text-primary text-decoration-underline">
                                {{ $esd->link_modul }}
                            </a>
                            <p class="text-muted small mt-1">
                                <i class="fas fa-info-circle me-1"></i> Pastikan link dapat diakses publik (contoh: Google
                                Drive, view only)
                            </p>
                        </div>
                    @endif

                    @if ($esd->media_pembelajaran)
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold">Media Pembelajaran</h6>
                            <a href="{{ $esd->media_pembelajaran }}" target="_blank"
                                class="text-primary text-decoration-underline">
                                {{ $esd->media_pembelajaran }}
                            </a>
                            <p class="text-muted small mt-1">
                                <i class="fas fa-info-circle me-1"></i> Pastikan media dapat diakses publik (contoh: Google
                                Drive, YouTube, dll)
                            </p>
                        </div>
                    @endif
                </div>
                {{-- komentar --}}
                
<!-- 🗨️ Bagian Komentar -->
<h5 class="fw-bold mt-4 mb-3">Komentar</h5>

@if ($esd->status === 'published')
    <!-- Form tambah komentar -->
    <form action="{{ route('comments.store') }}" method="POST" class="mb-4">
        @csrf
        <input type="hidden" name="commentable_id" value="{{ $esd->id }}">
        <input type="hidden" name="commentable_type" value="App\Models\EsdClass">

        <div class="mb-3">
            <textarea name="content" class="form-control" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary rounded-3">
            <i class="fas fa-paper-plane me-1"></i> Kirim Komentar
        </button>
    </form>
@else
    <div class="alert alert-warning">
        <i class="fas fa-info-circle me-2"></i>
        ESD ini masih berstatus <strong>Draft</strong> sehingga komentar belum dapat ditambahkan.
    </div>
@endif

<!-- Daftar komentar -->
@forelse($esd->comments as $comment)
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
                        <small class="text-muted d-block">{{ $reply->created_at->diffForHumans() }}</small>
                    </div>
                </div>

                <!-- Tombol hapus balasan -->
                @if (Auth::id() === $reply->user_id || Auth::user()->role === 'admin')
                    <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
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
            <input type="hidden" name="commentable_id" value="{{ $esd->id }}">
            <input type="hidden" name="commentable_type" value="App\Models\EsdClass">
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">

            <textarea name="content" class="form-control form-control-sm mb-2" rows="2" placeholder="Balas komentar..."></textarea>
            <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Balas</button>
        </form>
    </div>
@empty
    <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
@endforelse
            </div>
        </div>
    </div>

    <!-- Modal Fullscreen Gambar -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-body d-flex justify-content-center align-items-center">
                    <img id="modalImage" src="" class="img-fluid rounded shadow-lg" alt="Fullscreen">
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        function showImageFull(url) {
            document.getElementById('modalImage').src = url;
            new bootstrap.Modal(document.getElementById('imageModal')).show();
        }
    </script>
@endsection
