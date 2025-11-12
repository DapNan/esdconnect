@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-7 align-self-center">
            <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Edit Materi</h4>
            <div class="d-flex align-items-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.materi.index') }}" class="text-muted">Materi</a></li>
                        <li class="breadcrumb-item text-muted active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-dark">Edit Materi</h4>

                    <!-- Form Edit -->
                    <form action="{{ route('admin.materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Judul -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Judul Materi</label>
                            <input type="text" name="title" id="title" class="form-control rounded-3"
                                value="{{ old('title', $materi->title) }}" placeholder="Masukkan judul materi" required>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea name="description" id="description" class="form-control rounded-3" rows="3" required>{{ old('description', $materi->description) }}</textarea>
                        </div>

                        <!-- Konten -->
                        <div class="mb-3">
                            <label for="content" class="form-label fw-semibold">Isi Materi</label>
                            <textarea name="content" id="content" class="form-control rounded-3" rows="6" required>{{ old('content', $materi->content) }}</textarea>
                        </div>

                        <!-- Thumbnail -->
                        <div class="mb-4">
                            <label for="thumbnail" class="form-label fw-semibold">Thumbnail</label>
                            <input type="file" name="thumbnail" id="thumbnail" class="form-control rounded-3" accept="image/*">
                            <small class="text-muted d-block mt-1">
                                *Usahakan foto yang diunggah berorientasi <span class="fw-semibold">landscape</span>.
                            </small>

                            @if($materi->thumbnail)
                                <div class="mt-3">
                                    <p class="text-muted mb-2">Thumbnail saat ini:</p>
                                    <img src="{{ asset('storage/'.$materi->thumbnail) }}" alt="Thumbnail"
                                         class="img-fluid rounded-3 border" style="max-height: 200px;">
                                </div>
                            @endif

                            <!-- Preview Thumbnail Baru -->
                            <div class="mt-3">
                                <img id="preview" src="#" alt="Preview Thumbnail"
                                     class="img-fluid rounded-3 border d-none" style="max-height: 200px;">
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-select rounded-3">
                                <option value="draft" {{ $materi->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ $materi->status === 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary me-2 rounded-3">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Perubahan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Preview Gambar -->
<script>
document.getElementById('thumbnail').addEventListener('change', function(event) {
    const [file] = event.target.files;
    const preview = document.getElementById('preview');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
});
</script>
@endsection
