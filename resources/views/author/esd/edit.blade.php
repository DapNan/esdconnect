@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row align-items-center">
        <div class="col-7 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">
                Edit ESD Dalam Kelas
            </h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('author.esd.index') }}" class="text-muted">ESD</a>
                        </li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="col-5 align-self-center text-end">
            <a href="{{ route('author.esd.index') }}" class="btn btn-secondary rounded-3 px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card shadow-sm rounded-4 border-0 mt-4">
        <div class="card-body">
            <form action="{{ route('author.esd.update', $esd->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul ESD</label>
                    <input type="text" name="title" id="title" class="form-control rounded-3"
                           value="{{ old('title', $esd->title) }}" required>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" class="form-control rounded-3">{{ old('description', $esd->description) }}</textarea>
                </div>

                <!-- Konten -->
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Konten / Materi ESD</label>
                    <textarea name="content" id="content" rows="6" class="form-control rounded-3">{{ old('content', $esd->content) }}</textarea>
                </div>

                <!-- Thumbnail -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Thumbnail (opsional)</label>
                    @if($esd->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $esd->thumbnail) }}" 
                                 alt="Thumbnail"
                                 class="rounded shadow-sm"
                                 style="height: 150px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" name="thumbnail" class="form-control rounded-3">
                </div>

                <!-- Foto Kegiatan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Kegiatan (opsional)</label>
                    @if($esd->foto_kegiatan)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $esd->foto_kegiatan) }}" 
                                 alt="Foto Kegiatan"
                                 class="rounded shadow-sm"
                                 style="height: 150px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" name="foto_kegiatan" class="form-control rounded-3">
                </div>

                <!-- Link Modul -->
                <div class="mb-3">
                    <label for="link_modul" class="form-label fw-semibold">Link Modul</label>
                    <input type="url" name="link_modul" id="link_modul"
                           value="{{ old('link_modul', $esd->link_modul) }}"
                           class="form-control rounded-3"
                           placeholder="Masukkan link Google Drive (view only)">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i> Upload modul di Google Drive dan pastikan link dapat dilihat publik.
                    </small>
                </div>

                <!-- Media Pembelajaran -->
                <div class="mb-3">
                    <label for="media_pembelajaran" class="form-label fw-semibold">Media Pembelajaran</label>
                    <input type="url" name="media_pembelajaran" id="media_pembelajaran"
                           value="{{ old('media_pembelajaran', $esd->media_pembelajaran) }}"
                           class="form-control rounded-3"
                           placeholder="Masukkan link video / media (YouTube / Drive)">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i> Pastikan media dapat diakses publik.
                    </small>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select rounded-3">
                        <option value="draft" {{ $esd->status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ $esd->status === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>

                <!-- Tombol Simpan -->
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary rounded-3 px-4">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
