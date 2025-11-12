@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Materi</h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('author.dashboard') }}" class="text-muted">Author</a>
                        </li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Materi</li>
                    </ol>
                </nav>
            </div>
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
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <form action="{{ route('author.materi.index') }}" method="GET" 
              class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            
            <!-- Cari Materi -->
            <div class="flex-grow-1" style="min-width: 250px;">
                <label for="search" class="form-label fw-semibold text-dark mb-1">Cari Materi</label>
                <input type="text" name="search" id="search" 
                       class="form-control rounded-3 shadow-sm border-0" 
                       placeholder="Cari judul materi..."
                       value="{{ $search }}">
            </div>

            <!-- Tampilkan -->
            <div style="min-width: 200px;">
                <label for="per_page" class="form-label fw-semibold text-dark mb-1">Tampilkan</label>
                <select name="per_page" id="per_page" 
                        class="form-select rounded-3 shadow-sm border-0">
                    <option value="4" {{ $perPage == 4 ? 'selected' : '' }}>4 per halaman</option>
                    <option value="8" {{ $perPage == 8 ? 'selected' : '' }}>8 per halaman</option>
                    <option value="12" {{ $perPage == 12 ? 'selected' : '' }}>12 per halaman</option>
                    <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20 per halaman</option>
                </select>
            </div>

            <!-- Tombol Filter -->
            <div>
                <button type="submit" 
                        class="btn rounded-3 fw-semibold shadow-sm px-4 py-2" 
                        style="background-color: #6379F4; color: white; min-width: 120px;">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>


    <!-- Daftar Materi -->
    <div class="row mt-4">
        @forelse($materis as $materi)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <!-- Thumbnail -->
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

                    <!-- Isi -->
                    <div class="card-body">
                        <a href="{{ route('author.materi.show', $materi->id) }}" class="text-decoration-none text-dark">
                            <h5 class="card-title fw-bold mb-3">{{ $materi->title }}</h5>
                        </a>

                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $materi->user->profile_photo ? asset('storage/'.$materi->user->profile_photo) : 'https://i.pravatar.cc/40' }}"
                                 alt="Penulis"
                                 class="rounded-circle me-2"
                                 width="40"
                                 height="40">
                            <div>
                                <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">{{ $materi->user->name ?? 'Author' }}</h6>
                                <small class="text-muted">{{ ucfirst($materi->status) }}</small>
                            </div>
                        </div>

                        <p class="card-text text-muted mb-0" style="font-size: 0.9rem;">
                            {{ Str::limit($materi->description, 100) }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <p class="text-muted">Belum ada materi yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $materis->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
