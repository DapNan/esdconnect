@extends('layouts.public')

@section('title', $esd->title . ' - ESD CONNECT')

@section('content')
<div class="container py-5" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="fw-bold mb-3">{{ $esd->title }}</h1>

            <div class="d-flex align-items-center mb-4">
                @if($esd->user && $esd->user->profile_photo)
                    <img src="{{ asset('storage/'.$esd->user->profile_photo) }}"
                         alt="{{ $esd->user->name }}"
                         class="rounded-circle me-2"
                         style="width: 45px; height: 45px; object-fit: cover;">
                @else
                    @php
                        $name = $esd->user->name ?? 'User';
                        $initials = collect(explode(' ', $name))
                                        ->map(fn($part) => strtoupper(Str::substr($part, 0, 1)))
                                        ->take(2)
                                        ->join('');
                    @endphp
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                         style="width: 45px; height: 45px; font-weight: 600; font-size: 1rem;">
                        {{ $initials }}
                    </div>
                @endif
                <div>
                    <small class="fw-semibold d-block">{{ $esd->user->name ?? 'Author' }}</small>
                    <small class="text-muted">{{ $esd->created_at->format('d M Y') }}</small>
                </div>
            </div>

            @if($esd->thumbnail)
                <img src="{{ asset('storage/' . $esd->thumbnail) }}"
                     alt="{{ $esd->title }}"
                     class="w-100 rounded mb-4 shadow-sm"
                     style="object-fit: cover; max-height: 450px; cursor: pointer;"
                     onclick="showImageFull('{{ asset('storage/' . $esd->thumbnail) }}')">
            @endif

            @php
                $content = $esd->content ?? $esd->description;
                $content = nl2br(e($content));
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

            <div class="content-body mb-4">
                {!! $content !!}
            </div>

            @if($esd->foto_kegiatan)
                <div class="mt-4">
                    <h5 class="fw-bold mb-3">Foto Kegiatan</h5>
                    <img src="{{ asset('storage/' . $esd->foto_kegiatan) }}"
                         alt="Foto Kegiatan"
                         class="img-fluid rounded shadow-sm"
                         style="max-height: 300px; object-fit: cover; cursor: pointer;"
                         onclick="showImageFull('{{ asset('storage/' . $esd->foto_kegiatan) }}')">
                </div>
            @endif

            <hr class="my-4">

            <div class="row">
                @if($esd->link_modul)
                    <div class="col-md-6 mb-3">
                        <h6 class="fw-bold">Link Modul</h6>
                        <a href="{{ $esd->link_modul }}" target="_blank" class="text-primary text-decoration-underline">
                            {{ $esd->link_modul }}
                        </a>
                    </div>
                @endif

                @if($esd->media_pembelajaran)
                    <div class="col-md-6 mb-3">
                        <h6 class="fw-bold">Media Pembelajaran</h6>
                        <a href="{{ $esd->media_pembelajaran }}" target="_blank" class="text-primary text-decoration-underline">
                            {{ $esd->media_pembelajaran }}
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-outline-primary">
                    ← Kembali
                </a>
            </div>

        </div>
    </div>
</div>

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
