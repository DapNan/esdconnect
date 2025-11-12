@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Materi</h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Admin</a></li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Materi</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Tombol Tambah Materi -->
        <div class="col-5 align-self-center text-end">
            <a href="{{ route('admin.materi.create') }}" class="btn btn-primary rounded-3 px-4">
                <i class="fas fa-plus me-2"></i> Tambah Materi
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!-- Alert sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
<div class="card shadow-sm rounded-4 border-0">
    <div class="card-body">
        <form action="{{ route('admin.materi.index') }}" method="GET" class="row g-3 align-items-center">
            <!-- Filter Status -->
            <div class="col-md-3">
                <label for="status" class="form-label mb-0 fw-semibold">Status</label>
                <select name="status" id="status" class="form-select rounded-3">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            <!-- Search -->
            <div class="col-md-4">
                <label for="search" class="form-label mb-0 fw-semibold">Cari Materi</label>
                <input type="text" name="search" id="search" class="form-control rounded-3"
                       placeholder="Cari judul materi..."
                       value="{{ $search }}">
            </div>

            <!-- Per Page -->
            <div class="col-md-3">
                <label for="per_page" class="form-label mb-0 fw-semibold">Tampilkan</label>
                <select name="per_page" id="per_page" class="form-select rounded-3">
                    <option value="4" {{ $perPage == 4 ? 'selected' : '' }}>4 per halaman</option>
                    <option value="8" {{ $perPage == 8 ? 'selected' : '' }}>8 per halaman</option>
                    <option value="12" {{ $perPage == 12 ? 'selected' : '' }}>12 per halaman</option>
                    <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20 per halaman</option>
                </select>
            </div>

            <!-- Tombol Submit -->
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-primary rounded-3 mt-4 w-100">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">
    {{ $materis->links('pagination::bootstrap-5') }}
</div>

    <div class="row">
        @forelse($materis as $materi)
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <!-- Gambar -->
                @if($materi->thumbnail)
                    <img src="{{ asset('storage/' . $materi->thumbnail) }}" class="card-img-top" alt="{{ $materi->title }}" style="height: 180px; object-fit: cover;">
                @else
                    <img src="{{ asset('assets/images/no-image.jpg') }}" class="card-img-top" alt="No Image" style="height: 180px; object-fit: cover;">
                @endif

                <!-- Isi Card -->
                <div class="card-body">
                    <a href="{{route('admin.materi.show',$materi->id)}}" class="text-decoration-none text-dark">
                        <h5 class="card-title fw-bold mb-3">{{ $materi->title }}</h5>
                    </a>

                    <!-- Profil Penulis -->
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $materi->user->profile_photo ? asset('storage/'.$materi->user->profile_photo) : 'https://i.pravatar.cc/40' }}"
                             alt="Penulis"
                             class="rounded-circle me-2"
                             width="40"
                             height="40">
                        <div>
                            <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">{{ $materi->user->name ?? 'Admin' }}</h6>
                            <small class="text-muted">{{ ucfirst($materi->status) }}</small>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <p class="card-text text-muted mb-0" style="font-size: 0.9rem;">
                        {{ Str::limit($materi->description, 100) }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <p class="text-muted">Belum ada materi yang ditambahkan.</p>
        </div>
        @endforelse
        @if($draftMateris->count() > 0)
<div class="container-fluid mt-5">
    <div class="row align-items-start">

        <!-- Bagian Kiri -->
        <div class="col-lg-8">
            <!-- Header kiri: judul + tombol panah -->
            <div class="d-flex align-items-center mb-3">
                <h4 class="fw-bold mb-0 me-3">Lanjutkan Menulis</h4>
                <div class="d-flex align-items-center">
                    <button class="btn btn-light border-0 shadow-sm rounded-circle me-2"
                            type="button"
                            data-bs-target="#draftCarousel"
                            data-bs-slide="prev"
                            style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn btn-light border-0 shadow-sm rounded-circle"
                            type="button"
                            data-bs-target="#draftCarousel"
                            data-bs-slide="next"
                            style="width: 36px; height: 36px;">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Carousel Card Draft -->
            <div id="draftCarousel" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner">
                    @foreach($draftMateris as $index => $materi)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="max-width: 420px;">
                                @if($materi->thumbnail)
                                    <img src="{{ asset('storage/' . $materi->thumbnail) }}" 
                                         class="card-img-top" 
                                         alt="{{ $materi->title }}" 
                                         style="height: 180px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/images/no-image.jpg') }}" 
                                         class="card-img-top" 
                                         alt="No Image" 
                                         style="height: 180px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <a href="{{ route('admin.materi.show', $materi->id) }}" 
                                       class="text-decoration-none text-dark">
                                        <h5 class="card-title fw-bold text-truncate mb-2">
                                            {{ $materi->title }}
                                        </h5>
                                    </a>
                                    <p class="text-muted mb-3" style="font-size: 0.9rem;">
                                        {{ $materi->user->name ?? 'Admin' }} | Draft
                                    </p>
                                    <a href="{{ route('admin.materi.edit', $materi->id) }}" 
                                       class="btn btn-primary rounded-3 px-4">
                                       <i class="fas fa-pen me-2"></i> Lanjutkan Menulis
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bagian Kanan -->
      <!-- Bagian Kanan -->
<div class="col-lg-4 d-flex justify-content-end">
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center d-flex flex-column justify-content-center align-items-center"
         style="background-color: #f3e9ff; width: 100%; max-width: 320px; height: 320px;">
        <span class="badge bg-white text-dark mb-3 px-3 py-2 shadow-sm" 
              style="border-radius: 1rem;">Berbagi</span>
        <h4 class="fw-bold text-dark mb-4">
            Tulis Idemu<br>Sekarang!
        </h4>
        <a href="{{ route('admin.materi.create') }}" 
           class="btn btn-dark rounded-pill px-4 py-2">
            Mulai <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

    </div>
</div>
@endif

    </div>
</div>
@endsection
