@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row align-items-center">
        <div class="col-7 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">
                ESD Dalam Kelas 
            </h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted">Admin</a>
                        </li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">
                            ESD Dalam Kelas
                        </li>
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
<!-- Search -->
<div class="row mb-4">
    <div class="col-md-6">
        <form action="{{ route(Auth::user()->role === 'admin' ? 'admin.esd.index' : 'author.esd.index') }}" method="GET">
            <div class="input-group">
                <input type="text" name="search" class="form-control rounded-start"
                       placeholder="Cari berdasarkan judul atau penulis..."
                       value="{{ request('search') }}">
                <button class="btn btn-outline-primary rounded-end" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

    <!-- Daftar ESD -->
    <div class="row mt-4">
        @forelse($esds as $esd)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                  @if($esd->thumbnail)
    <img src="{{ asset('storage/' . $esd->thumbnail) }}"
         class="card-img-top"
         alt="{{ $esd->title }}"
         style="height: 180px; object-fit: cover;">
@else
    <img src="https://picsum.photos/400/180?random={{ $esd->id }}"
         class="card-img-top"
         alt="Random Landscape"
         style="height: 180px; object-fit: cover;">
@endif

                    <div class="card-body d-flex flex-column">
                        <a href="{{route('admin.esd.show', $esd->id)}}">

                        <h5 class="card-title fw-bold mb-2">{{ $esd->title }}</h5>

                        </a>
                        <div class="d-flex align-items-center mb-2">
                            <img src="{{ $esd->user->profile_photo ? asset('storage/'.$esd->user->profile_photo) : 'https://ui-avatars.com/api/?name='. urlencode($esd->user->name)  }}"
                                 alt="Author"
                                 class="rounded-circle me-2"
                                 width="40"
                                 height="40">
                            <div>
                                <small class="fw-semibold d-block">{{ $esd->user->name ?? 'Author' }}</small>
                                <small class="text-muted">{{ ucfirst($esd->status) }}</small>
                            </div>
                        </div>

                        <p class="card-text text-muted mb-3" style="font-size: 0.9rem;">
                            {{ Str::limit($esd->description, 100) }}
                        </p>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                           
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <p class="text-muted mb-0">Belum ada ESD yang sudah dipublish.</p>
            </div>
        @endforelse
        <div class="d-flex justify-content-center mt-4">
    {{ $esds->links('pagination::bootstrap-5') }}
</div>

    </div>

</div>
@endsection
