@extends('layouts.app')

@section('content')

<div class="page-breadcrumb mb-3">
    <h4 class="fw-bold text-dark mb-1">Tambah Materi</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a class="text-muted" href="{{ route('admin.dashboard') }}">Admin</a></li>
            <li class="breadcrumb-item text-muted">Materi</li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <form action="{{ route('admin.materi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="fw-semibold mb-1">Judul Materi</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Perubahan Wujud Benda" required>
                        </div>

                        <div class="mb-4">
                            <label class="fw-semibold mb-1">Deskripsi Singkat</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Tuliskan gambaran umum materi" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="fw-semibold mb-1">Isi Materi</label>
                            <textarea name="content" id="editor" class="form-control" rows="6"
                                placeholder="Tuliskan isi materi secara lengkap..." required></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-semibold mb-1">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="draft">Draft</option>
                                    <option value="published">Publikasikan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-semibold mb-1">Thumbnail</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
                                <small class="text-muted">Gunakan gambar landscape.</small>
                            </div>
                        </div>

                        <div class="mt-3">
                            <img id="preview" style="max-height:200px;" class="img-fluid rounded-3 border d-none">
                        </div>

                        <hr class="my-4">

                        <div class="text-end">
                            <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.querySelector('input[name="thumbnail"]').addEventListener('change', function(e){
    const img = document.getElementById('preview');
    const file = e.target.files[0];
    if(file){
        img.src = URL.createObjectURL(file);
        img.classList.remove('d-none');
    }
});
</script>

@endsection
