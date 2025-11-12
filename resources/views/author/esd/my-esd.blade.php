@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row align-items-center">
        <div class="col-7 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">
                Tulisan Saya
            </h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('author.dashboard') }}" class="text-muted">Author</a>
                        </li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Tulisan Saya</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="col-5 align-self-center text-end">
            <a href="{{ route('author.esd.create') }}" class="btn btn-primary rounded-3 px-4">
                <i class="fas fa-plus me-2"></i> Tambah ESD Dalam Kelas
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row mt-4">
        @forelse($esds as $esd)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    @if($esd->thumbnail)
                        <img src="{{ asset('storage/' . $esd->thumbnail) }}"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;"
                             alt="{{ $esd->title }}">
                    @else
                        <img src="{{ asset('assets/images/no-image.jpg') }}"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;"
                             alt="No Image">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2">{{ $esd->title }}</h5>
                        <small class="text-muted d-block mb-2">Status: {{ ucfirst($esd->status) }}</small>

                        <p class="text-muted small flex-grow-1">{{ Str::limit($esd->description, 100) }}</p>

                        <div class="d-flex justify-content-between mt-auto">
                            <a href="{{route('author.esd.show',$esd->id)}}" class="btn btn-sm btn-outline-primary rounded-3 px-3">
                                <i class="fas fa-eye me-1"></i> Lihat
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <p class="text-muted mb-0">Belum ada ESD yang kamu buat.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
