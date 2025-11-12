@extends('layouts.app')

@section('content')

 <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Details User</h4>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="index.html" class="text-muted">Admin</a></li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">User</li>
                        </ol>
                    </nav>
                </div>
            </div>

        </div>
    </div><div class="container-fluid py-5" style="background-color: #f8f9fa;">
    <div class="container rounded bg-white shadow p-4">
        <div class="row">
            <!-- Kolom kiri: Foto profil -->
            <div class="col-md-3 border-end text-center d-flex flex-column align-items-center justify-content-center">
                @if ($user->profile_photo)
                    <img class="rounded-circle mb-3 shadow-sm" width="160" height="160"
                         src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo">
                @else
                    <img class="rounded-circle mb-3 shadow-sm" width="160" height="160"
                         src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D8ABC&color=fff" alt="Default Avatar">
                @endif

                <h5 class="fw-bold mt-2">{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->email }}</p>

                @if(!empty($user->kategori) && $user->kategori !== 'tidak menyebutkan')
                    <span class="badge bg-primary mt-2 px-3 py-2">{{ ucfirst($user->kategori) }}</span>
                @endif
            </div>

            <!-- Kolom kanan: Detail user -->
            <div class="col-md-9">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-secondary mb-0">
                            <i class="bi bi-person-lines-fill me-2"></i> Detail User
                        </h4>
                        
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Nama</h6>
                            <p class="fw-semibold mb-0">{{ $user->name }}</p>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Email</h6>
                            <p class="fw-semibold mb-0">{{ $user->email }}</p>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Kategori</h6>
                            <p class="fw-semibold mb-0">
                                {{ $user->kategori && $user->kategori !== 'tidak menyebutkan' ? ucfirst($user->kategori) : '-' }}
                            </p>
                        </div>

                        <div class="col-md-12">
                            <h6 class="text-muted mb-1">Bio</h6>
                            <div class="p-3 rounded bg-light">
                                {{ $user->bio ?? 'Tidak ada bio.' }}
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="text-end">
                        <a href="{{ route('admin.user') }}" class="btn btn-secondary px-4">
                            <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
