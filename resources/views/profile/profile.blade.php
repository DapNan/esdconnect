@extends('layouts.app')

@section('content')
   <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">My Profile</h4>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="index.html" class="text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid">
    <div class="container rounded bg-white mb-5">
        <div class="row">
            <!-- Bagian kiri: foto profil -->
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    @if ($user->profile_photo)
                        <img class="rounded-circle mt-5" width="150px" height="150px"
                            src="{{ asset('storage/' . $user->profile_photo) }}">
                    @else
                        <img class="rounded-circle mt-5" width="150px"
                            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}">
                    @endif

                    <span class="font-weight-bold mt-3">{{ $user->name }}</span>
                    <span class="text-black-50">{{ $user->email }}</span>
                </div>
            </div>

            <!-- Bagian kanan: informasi pribadi -->
            <div class="col-md-9">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Personal Information</h4>
                        <div class="mt-4 text-center">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                           <i class="fas fa-edit me-2"></i> Edit Profile
                        </a>
                    </div>
                    </div>

                    <div class="row mt-2">
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label class="labels">Nama</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="labels">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" readonly>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label class="labels">Kategori</label>
                            <input type="text" class="form-control"
                                value="{{ $user->kategori && $user->kategori !== 'tidak menyebutkan' ? ucfirst($user->kategori) : '' }}"
                                readonly>
                        </div>

                        <!-- Bio -->
                        <div class="col-md-12 mt-3">
                            <label class="labels">Bio</label>
                            <textarea class="form-control" rows="4" readonly>{{ $user->bio }}</textarea>
                        </div>
                    </div>

                    

                </div>
            </div>
        </div>
    </div>
</div>



@endsection
