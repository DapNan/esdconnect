@extends('layouts.public')

@section('title', $materi->title . ' - ESD CONNECT')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Judul --}}
            <h1 class="fw-bold mb-3">{{ $materi->title }}</h1>

            {{-- Info Penulis --}}
            <div class="d-flex align-items-center mb-4">
                @if($materi->user && $materi->user->profile_photo)
                    <img src="{{ asset('storage/'.$materi->user->profile_photo) }}"
                         alt="{{ $materi->user->name }}"
                         class="rounded-circle me-2"
                         style="width: 45px; height: 45px; object-fit: cover;">
                @else
                    @php
                        $name = $materi->user->name ?? 'User';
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
                    <small class="fw-semibold d-block">{{ $materi->user->name ?? 'Author' }}</small>
                    <small class="text-muted">{{ $materi->created_at->format('d M Y') }}</small>
                </div>
            </div>

            {{-- Thumbnail --}}
            @if($materi->thumbnail)
                <img src="{{ asset('storage/' . $materi->thumbnail) }}"
                     alt="{{ $materi->title }}"
                     class="w-100 rounded mb-4"
                     style="object-fit: cover; max-height: 450px;">
            @endif

            {{-- Konten / Deskripsi --}}
            <div class="content-body">
                {!! nl2br(e($materi->description)) !!}
            </div>

            {{-- Tombol Kembali Dinamis --}}
            <div class="mt-4">
                @php
                    // jika berasal dari halaman "lihat semua" (misalnya route: materi.public.index)
                    $backUrl = url()->previous();
                    $isFromIndex = Str::contains($backUrl, route('materi.public.index', [], false));
                @endphp

                <a href="{{ $isFromIndex ? route('materi.public.index') : url('/') }}"
                   class="btn btn-outline-primary">
                   ← Kembali ke {{ $isFromIndex ? 'semua Materi' : 'beranda' }}
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
