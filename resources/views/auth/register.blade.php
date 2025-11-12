@extends('layouts.auth')

@section('content')
<section class="d-flex justify-content-center align-items-start main-section" style="
    min-height: 100vh;
    background: linear-gradient(180deg, #ffffff, #3015ff);
    padding: 60px 0;
">
  <div class="container d-flex justify-content-center align-items-start">
    <div class="row d-flex justify-content-center w-100">
      <div class="col col-xl-12">
        <div class="card shadow-lg border-0 mx-auto" 
             style="border-radius: 1.5rem; max-width: 600px; width: 90%; margin-top: 30px;">
          <div class="row g-0">
            <div class="col-md-12 d-flex align-items-center bg-white rounded-4">
              <div class="card-body p-4 p-lg-5 text-black w-100">

                {{-- Tombol Kembali ke Beranda --}}
                <div class="mb-4 text-start">
                  <a href="{{ url('/') }}" 
                     class="btn btn-light border d-inline-flex align-items-center shadow-sm"
                     style="border-radius: 10px; font-weight: 500;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                  </a>
                </div>

                {{-- LOGO --}}
                <div class="d-flex align-items-center mb-4 pb-1 justify-content-center">
                  <a href="{{ route('welcome') }}">
                    <img src="{{ asset('images/LOGO_ESD_Connect.png') }}" alt="Logo" 
                         class="me-3" style="height: 55px; width: 55px; object-fit: contain;">
                  </a>
                  <span class="h2 fw-bold mb-0">ESD CONNECT</span>
                </div>

                <h5 class="fw-normal mb-3 pb-2 text-center" style="letter-spacing: 1px;">Create your account</h5>

                {{-- FORM REGISTER --}}
                <form method="POST" action="{{ route('register') }}">
                  @csrf

                  {{-- NAMA LENGKAP --}}
                  <div class="form-outline mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input 
                      id="name" 
                      type="text" 
                      class="form-control form-control-lg @error('name') is-invalid @enderror" 
                      name="name" 
                      value="{{ old('name') }}" 
                      required 
                      autocomplete="name" 
                      autofocus 
                      placeholder="Masukkan nama lengkap"
                    />
                    @error('name')
                      <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- EMAIL --}}
                  <div class="form-outline mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input 
                      id="email" 
                      type="email" 
                      class="form-control form-control-lg @error('email') is-invalid @enderror" 
                      name="email" 
                      value="{{ old('email') }}" 
                      required 
                      autocomplete="email" 
                      placeholder="Masukkan email"
                    />
                    @error('email')
                      <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- PASSWORD --}}
                  <div class="form-outline mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input 
                      id="password" 
                      type="password" 
                      class="form-control form-control-lg @error('password') is-invalid @enderror" 
                      name="password" 
                      required 
                      autocomplete="new-password" 
                      placeholder="Masukkan password"
                    />
                    @error('password')
                      <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- KONFIRMASI PASSWORD --}}
                  <div class="form-outline mb-3">
                    <label class="form-label" for="password-confirm">Konfirmasi Password</label>
                    <input 
                      id="password-confirm" 
                      type="password" 
                      class="form-control form-control-lg" 
                      name="password_confirmation" 
                      required 
                      autocomplete="new-password" 
                      placeholder="Ulangi password"
                    />
                  </div>

                  {{-- PILIH KATEGORI --}}
                  <div class="form-outline mb-4">
                    <label class="form-label" for="kategori">Kategori</label>
                    <select 
                      id="kategori" 
                      name="kategori" 
                      class="form-select form-select-lg @error('kategori') is-invalid @enderror" 
                      required
                    >
                      <option value="">-- Pilih Kategori --</option>
                      <option value="guru" {{ old('kategori') == 'guru' ? 'selected' : '' }}>Guru</option>
                      <option value="mahasiswa" {{ old('kategori') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                      <option value="tenaga pendidik" {{ old('kategori') == 'tenaga pendidik' ? 'selected' : '' }}>Tenaga Pendidik</option>
                      <option value="dosen" {{ old('kategori') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                      <option value="umum" {{ old('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                      <option value="tidak menyebutkan" {{ old('kategori') == 'tidak menyebutkan' ? 'selected' : '' }}>Tidak Menyebutkan</option>
                    </select>
                    @error('kategori')
                      <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  {{-- SUBMIT BUTTON --}}
                  <div class="pt-1 mb-4">
                    <button type="submit" class="btn btn-lg w-100 text-white" 
                      style="background-color: #393f81; border-radius: 10px;">
                      Register
                    </button>
                  </div>

                  {{-- LINK LOGIN --}}
                  <p class="mt-3 mb-5 pb-lg-2 text-center" style="color: #393f81;">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" style="color: #393f81; font-weight: 500;">Login di sini</a>
                  </p>

                  <div class="text-center">
                    <a href="#!" class="small text-muted me-2">Terms of use.</a>
                    <a href="#!" class="small text-muted">Privacy policy</a>
                  </div>

                </form>

              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
