@extends('layouts.public')

@section('title', 'ESD CONNECT')

@section('content')

  <!--====== HERO / HEADER AREA ======-->
  <section id="beranda" class="header-area header-eight">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 col-md-10 col-12 mx-auto text-center">
          <div class="header-content">
            <h1>Awali Perubahan dari Kelasmu</h1>
            <p>
              Mari bergerak bersama menghadirkan pembelajaran yang menyalakan semangat perubahan
              dan membentuk generasi peduli serta bertanggung jawab terhadap lingkungan melalui ESD.
            </p>
            <div class="button mt-3">
              <a href="{{ route('login') }}" class="btn primary-btn">Mulai Sekarang</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--====== ABOUT SECTION ======-->
  <section class="about-area about-five" id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-12">
          <div class="about-image-five">
            <svg class="shape" width="106" height="134" viewBox="0 0 106 134" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <!-- dekorasi lingkaran -->
            </svg>
          </div>
        </div>

        <div class="col-lg-8 col-md-10 col-12 mx-auto">
          <div class="about-five-content">
            <h6 class="small-title text-lg">Tentang Kami</h6>
            <h2 class="main-title fw-bold mb-4">
              Menginisiasi Gerakan Sekolah Berkelanjutan Berbasis ESD
            </h2>

            <p>
              Kami merupakan inisiator program <strong>Sekolah Berkelanjutan</strong> berbasis 
              <em>Education for Sustainable Development (ESD)</em> yang hadir sebagai jawaban atas tantangan masa depan.
            </p>

            <p>
              Melalui program ini, kami memfasilitasi pelatihan bagi guru untuk mengintegrasikan isu-isu keberlanjutan
              ke dalam proses pembelajaran dan kurikulum sekolah.
            </p>

            <ul class="about-list">
              <li>Pengembangan kebun hidroponik</li>
              <li>Pengelolaan dan pemilahan sampah</li>
              <li>Pembuatan biopori</li>
              <li>Penerapan prinsip ekonomi sirkular di sekolah</li>
            </ul>

            <p>
              Kami meyakini bahwa sekolah bukan hanya ruang untuk belajar, tetapi juga tempat untuk 
              <strong>beraksi dan berkolaborasi</strong>.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--====== FITUR SECTION ======-->
  <section id="fitur" class="services-area services-eight">
    <div class="section-title-five">
      <div class="container text-center">
        <h6>Fitur</h6>
        <h2 class="fw-bold">Fitur Utama</h2>
        <p>
          Platform ini menyediakan berbagai fitur untuk mendukung pembelajaran berbasis
          Education for Sustainable Development (ESD) secara lebih mudah dan kolaboratif.
        </p>
      </div>
    </div>

    <div class="container">
      <div class="row">
        <!-- Fitur 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="single-services">
            <div class="service-icon"><i class="lni lni-book"></i></div>
            <div class="service-content">
              <h4>Akses Materi Pembelajaran</h4>
              <p>Guru dapat mengakses materi ESD yang relevan dan siap digunakan di kelas.</p>
            </div>
          </div>
        </div>

        <!-- Fitur 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="single-services">
            <div class="service-icon"><i class="lni lni-leaf"></i></div>
            <div class="service-content">
              <h4>Berbagi Praktik Baik</h4>
              <p>Berbagi pengalaman dan proyek ESD yang menginspirasi sekolah lain.</p>
            </div>
          </div>
        </div>

        <!-- Fitur 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="single-services">
            <div class="service-icon"><i class="lni lni-comments"></i></div>
            <div class="service-content">
              <h4>Diskusi & Kolaborasi</h4>
              <p>Fasilitas forum untuk bertukar ide dan membangun komunitas ESD.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--====== CTA SECTION ======-->
  <section id="call-action" class="call-action">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-9">
          <div class="inner-content text-center">
            <h2>Kami Hadir Untuk Mendukung Perubahan</h2>
            <p>
              ESD CONNECT membantu guru, siswa, dan komunitas sekolah menciptakan pembelajaran yang bermakna
              dan berorientasi pada keberlanjutan.
            </p>
            <a href="{{ route('login') }}" class="btn primary-btn-outline mt-3">Mulai Sekarang</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--====== BLOG ESD ======-->
  <div id="blog" class="latest-news-area section">
    <div class="section-title-five text-center mb-5">
      <div class="container">
        <h6>Blog ESD Terbaru</h6>
        <h2 class="fw-bold">Inspirasi ESD Connect</h2>
        <p>Cerita dan inovasi terbaru dari guru-guru penerap ESD.</p>
      </div>
    </div>

    <div class="container">
      <div class="row g-4">
        @forelse($latestEsd->take(3) as $item)
          <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
              <div class="position-relative" style="height: 220px;">
                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}"
                  class="w-100 h-100" style="object-fit: cover;">
              </div>
              <div class="card-body">
                <a href="{{ route('esd.public.show', $item->slug) }}">
                  <h5 class="fw-bold">{{ $item->title }}</h5>
                </a>
                <p class="text-muted small mb-3">{{ Str::limit($item->description, 100) }}</p>

                <div class="d-flex align-items-center">
                  @if($item->user && $item->user->profile_photo)
                    <img src="{{ asset('storage/' . $item->user->profile_photo) }}"
                      class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                  @else
                    @php
                      $name = $item->user->name ?? 'User';
                      $initials = collect(explode(' ', $name))
                        ->map(fn($p) => strtoupper(Str::substr($p, 0, 1)))->take(2)->join('');
                    @endphp
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                      style="width:35px;height:35px;font-size:0.8rem;font-weight:600;">
                      {{ $initials }}
                    </div>
                  @endif
                  <small class="text-muted">by {{ $item->user->name ?? 'Admin' }}</small>
                </div>
              </div>
            </div>
          </div>
        @empty
          <p class="text-center text-muted">Belum ada postingan ESD.</p>
        @endforelse
      </div>

      @if($latestEsd->count() > 3)
        <div class="text-center mt-4">
          <a href="{{ route('esd.public.index') }}" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua</a>
        </div>
      @endif
    </div>
  </div>

  <!--====== BLOG MATERI ======-->
  <div id="blog-materi" class="latest-news-area section">
    <div class="section-title-five text-center mb-5">
      <div class="container">
        <h6>Blog Materi Terbaru</h6>
        <h2 class="fw-bold">Materi Pembelajaran</h2>
        <p>Kumpulan materi pembelajaran terkini untuk mendukung nilai-nilai keberlanjutan di kelas.</p>
      </div>
    </div>

    <div class="container">
      <div class="row g-4">
        @forelse($latestMateri->take(3) as $item)
          <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
              <div class="position-relative" style="height: 220px;">
                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}"
                  class="w-100 h-100" style="object-fit: cover;">
              </div>
              <div class="card-body">
                <a href="{{ route('materi.public.show', $item->slug) }}">
                  <h5 class="fw-bold">{{ $item->title }}</h5>
                </a>
                <p class="text-muted small mb-3">{{ Str::limit($item->description, 100) }}</p>

                <div class="d-flex align-items-center">
                  @if($item->user && $item->user->profile_photo)
                    <img src="{{ asset('storage/' . $item->user->profile_photo) }}"
                      class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                  @else
                    @php
                      $name = $item->user->name ?? 'User';
                      $initials = collect(explode(' ', $name))
                        ->map(fn($p) => strtoupper(Str::substr($p, 0, 1)))->take(2)->join('');
                    @endphp
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                      style="width:35px;height:35px;font-size:0.8rem;font-weight:600;">
                      {{ $initials }}
                    </div>
                  @endif
                  <small class="text-muted">by {{ $item->user->name ?? 'Admin' }}</small>
                </div>
              </div>
            </div>
          </div>
        @empty
          <p class="text-center text-muted">Belum ada materi yang diunggah.</p>
        @endforelse
      </div>

      @if($latestMateri->count() > 3)
        <div class="text-center mt-4">
          <a href="{{ route('materi.public.index') }}" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua</a>
        </div>
      @endif
    </div>
  </div>

@endsection
