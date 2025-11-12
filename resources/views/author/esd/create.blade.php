@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-breadcrumb">
        <div class="row align-items-center mb-3">
            <div class="col-7">
                <h4 class="page-title text-dark font-weight-medium mb-0">Tambah ESD Dalam Kelas</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('author.dashboard') }}" class="text-muted">Author</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('author.esd.index') }}" class="text-muted">ESD</a>
                        </li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
            <div class="col-5 text-end">
                <a href="{{ route('author.esd.index') }}" class="btn btn-secondary rounded-3 px-4">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Card Form -->
    <div class="card shadow-sm rounded-4">
        <div class="card-body">
            <form action="{{ route('author.esd.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul ESD</label>
                    <input type="text" class="form-control rounded-3 @error('title') is-invalid @enderror"
                           id="title" name="title" placeholder="Masukkan judul ESD..." value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea class="form-control rounded-3 @error('description') is-invalid @enderror"
                              id="description" name="description" rows="3"
                              placeholder="Tuliskan deskripsi singkat ESD...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konten --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Konten Lengkap</label>
                    <textarea class="form-control rounded-3 @error('content') is-invalid @enderror"
                              id="content" name="content" rows="6"
                              placeholder="Tulis isi atau penjelasan ESD di sini...">{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Thumbnail --}}
                <div class="mb-3">
                    <label for="thumbnail" class="form-label fw-semibold">Thumbnail (Gambar Utama)</label>
                    <input type="file" class="form-control rounded-3 @error('thumbnail') is-invalid @enderror"
                           id="thumbnail" name="thumbnail" accept="image/*">
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">*Opsional — Format: JPG, PNG. Maksimal 2MB.</small>
                </div>

                {{-- Foto Kegiatan --}}
                <div class="mb-3">
                    <label for="foto_kegiatan" class="form-label fw-semibold">Foto Kegiatan</label>
                    <input type="file" class="form-control rounded-3 @error('foto_kegiatan') is-invalid @enderror"
                           id="foto_kegiatan" name="foto_kegiatan" accept="image/*">
                    @error('foto_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">*Opsional — Format: JPG, PNG. Maksimal 2MB.</small>
                </div>

                {{-- Link Modul --}}
                <div class="mb-3">
                    <label for="link_modul" class="form-label fw-semibold">Link Modul Pembelajaran</label>
                    <input type="url" class="form-control rounded-3 @error('link_modul') is-invalid @enderror"
                           id="link_modul" name="link_modul" placeholder="Masukkan link modul (Google Drive)"
                           value="{{ old('link_modul') }}">
                    @error('link_modul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <b>Catatan:</b> Upload modul ke <b>Google Drive</b> dan pastikan link dapat diakses publik ("Siapa pun yang memiliki link bisa melihat").
                    </small>
                </div>

                {{-- Media Pembelajaran --}}
                <div class="mb-3">
                    <label for="media_pembelajaran" class="form-label fw-semibold">Link Media Pembelajaran</label>
                    <input type="url" class="form-control rounded-3 @error('media_pembelajaran') is-invalid @enderror"
                           id="media_pembelajaran" name="media_pembelajaran"
                           placeholder="Masukkan link media pembelajaran (Google Drive, YouTube, dll)"
                           value="{{ old('media_pembelajaran') }}">
                    @error('media_pembelajaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <b>Catatan:</b> Pastikan link bisa dilihat tanpa login (gunakan Google Drive atau platform lain dengan izin publik).
                    </small>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">Status Publikasi</label>
                    <select class="form-select rounded-3 @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Simpan sebagai konsep)</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Publish (Tampilkan sekarang)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Submit --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded-3 px-5">
                        <i class="fas fa-save me-2"></i> Simpan ESD
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
