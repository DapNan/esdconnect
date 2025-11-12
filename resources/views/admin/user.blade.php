@extends('layouts.app')

@section('content')
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">User Management</h4>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Admin</a></li>
                            <li class="breadcrumb-item text-muted active" aria-current="page">User</li>
                        </ol>
                    </nav>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="container">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center"
                        style="background-color:#155cd6; color:white;">
                        <h4 class="mb-0">User <strong>Management</strong></h4>
                    </div>

                    <div class="card-body">
                        {{-- Alert sukses --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Filter & Search --}}
                        <form method="GET" class="row g-3 mb-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Search by name, email, or kategori" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="kategori" class="form-select">
                                    <option value="">All Category</option>
                                    <option value="guru" {{ request('kategori') == 'guru' ? 'selected' : '' }}>Guru
                                    </option>
                                    <option value="mahasiswa" {{ request('kategori') == 'mahasiswa' ? 'selected' : '' }}>
                                        Mahasiswa</option>
                                    <option value="tenaga pendidik" {{ request('kategori') == 'tenaga pendidik' ? 'selected' : '' }}>
                                        Tenaga Pendidik</option>
                                    <option value="dosen" {{ request('kategori') == 'dosen' ? 'selected' : '' }}>
                                        Dosen</option>
                                    <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>
                                        Umum</option>
                                    <option value="tidak menyebutkan" {{ request('kategori') == 'tidak menyebutkan' ? 'selected' : '' }}>
                                        Tidak Menyebutkan</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="per_page" class="form-select">
                                    @foreach ([5, 10, 15, 25] as $num)
                                        <option value="{{ $num }}"
                                            {{ request('per_page') == $num ? 'selected' : '' }}>{{ $num }} / page
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                            <div class="col-md-1">
                                <a href="{{ route('admin.user') }}" class="btn btn-secondary w-100">Reset</a>
                            </div>
                        </form>

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Kategori</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $index => $user)
                                        <tr>
                                            <td>{{ $users->firstItem() + $index }}</td>
                                            <td>
                                                <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                                                    class="rounded-circle" width="40" height="40">
                                            </td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->kategori ?? '-' }}</td>

                                            <td>
                                                <a href="{{ route('users.show', $user->id) }}"
                                                    class="btn btn-sm btn-info text-white">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>


                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal" data-userid="{{ $user->id }}"
                                                    data-username="{{ $user->name }}">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Tidak ada data user.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <small>Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }}
                                entries</small>
                            {{ $users->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel"><i class="bi bi-exclamation-triangle"></i> Konfirmasi
                        Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus user <strong id="deleteUserName"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-userid');
            const userName = button.getAttribute('data-username');
            const deleteUserName = deleteModal.querySelector('#deleteUserName');
            const deleteForm = deleteModal.querySelector('#deleteForm');

            // Set nama user di teks modal
            deleteUserName.textContent = userName;

            // Update action form
            deleteForm.action = '/users/' + userId;
        });
    </script>
@endsection
