<section class="navbar-area navbar-nine">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <nav class="navbar navbar-expand-lg">
          <a class="navbar-brand d-flex align-items-center" href="/">
            <img 
              src="{{ asset('images/LOGO_ESD_Connect.png') }}" 
              alt="Logo ESD Connect" 
              class="me-2" 
              style="height: 35px;"
            >
            <p class="m-0 fw-bold fs-5">ESD CONNECT</p>
          </a>

          {{-- TOGGLER BUTTON (MOBILE) --}}
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNine" aria-controls="navbarNine" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="toggler-icon"></span>
            <span class="toggler-icon"></span>
            <span class="toggler-icon"></span>
          </button>

          {{-- NAVBAR CONTENT --}}
          <div class="collapse navbar-collapse sub-menu-bar" id="navbarNine">
            <ul class="navbar-nav me-auto">
              <li class="nav-item"><a href="{{ url('/') }}#beranda">Beranda</a></li>
              <li class="nav-item"><a href="{{ url('/') }}#about">Tentang Kami</a></li>
              <li class="nav-item"><a href="{{ url('/') }}#fitur">Fitur</a></li>
              <li class="nav-item"><a href="{{ url('/') }}#blog">Blog</a></li>

              {{-- Tambahan tombol auth untuk MOBILE --}}
              <li class="nav-item d-lg-none mt-3">
                @auth
                    <a href="{{ url('/home') }}" class="btn w-100 btn-outline-primary mb-2">Home</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn w-100 btn-dark">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn w-100 btn-outline-primary mb-2">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn w-100 btn-primary">Daftar</a>
                    @endif
                @endauth
              </li>
            </ul>

            {{-- TOMBOL AUTH UNTUK DESKTOP --}}
            <div class="auth-buttons d-none d-lg-flex align-items-center">
              @auth
                  <a href="{{ url('/home') }}" class="btn-nav me-2">Home</a>
                  <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="btn-nav btn-dark-nav">Logout</button>
                  </form>
              @else
                  <a href="{{ route('login') }}" class="btn-nav me-2">Masuk</a>
                  @if (Route::has('register'))
                      <a href="{{ route('register') }}" class="btn-nav btn-primary-nav">Daftar</a>
                  @endif
              @endauth
            </div>
          </div>
        </nav>
      </div>
    </div>
  </div>
</section>
