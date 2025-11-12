@extends('layouts.public')

@section('title', 'Materi - ESD CONNECT')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4 fw-bold">Semua Materi</h2>

  <div class="row g-4">
    @foreach($allMateri as $item)
    <div class="col-lg-4 col-md-6">
      <div class="card h-100 shadow-sm">
        <img src="{{ asset('storage/' . $item->thumbnail) }}" class="card-img-top" alt="{{ $item->title }}">
        <div class="card-body">
                      <a href="{{ route('materi.public.show', $item->slug) }}">
            <h5 class="card-title fw-bold mb-2">{{ $item->title }}</h5>
            </a>
          <p class="text-muted small">{{ Str::limit($item->description, 100) }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection
