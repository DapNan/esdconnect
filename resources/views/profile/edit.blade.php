@extends('layouts.app')

@section('content')
    {{-- <div class="container">
    <h2>Edit Profile</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
        </div>

        <div class="form-group">
            <label for="profile_photo">Profile Photo:</label>
            <input type="file" name="profile_photo" class="form-control">
            <p>foto profilmu :</p>
            @if ($user->profile_photo)
                <img src="{{ asset('storage/'.$user->profile_photo) }}" width="80">
            @endif
        </div>

        <button type="submit" class="btn btn-primary mt-2">Update</button>
    </form>
</div> --}}
    {{-- 
<div class="container rounded bg-white mt-5 mb-5">
    <div class="row">
        <div class="col-md-3 border-right">
            <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"><span class="font-weight-bold">Edogaru</span><span class="text-black-50">edogaru@mail.com.my</span><span> </span></div>
        </div>
        <div class="col-md-5 border-right">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Profile Settings</h4>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6"><label class="labels">Name</label><input type="text" class="form-control" placeholder="first name" value=""></div>
                    <div class="col-md-6"><label class="labels">Surname</label><input type="text" class="form-control" value="" placeholder="surname"></div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12"><label class="labels">Mobile Number</label><input type="text" class="form-control" placeholder="enter phone number" value=""></div>
                    <div class="col-md-12"><label class="labels">Address Line 1</label><input type="text" class="form-control" placeholder="enter address line 1" value=""></div>
                    <div class="col-md-12"><label class="labels">Address Line 2</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                    <div class="col-md-12"><label class="labels">Postcode</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                    <div class="col-md-12"><label class="labels">State</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                    <div class="col-md-12"><label class="labels">Area</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                    <div class="col-md-12"><label class="labels">Email ID</label><input type="text" class="form-control" placeholder="enter email id" value=""></div>
                    <div class="col-md-12"><label class="labels">Education</label><input type="text" class="form-control" placeholder="education" value=""></div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6"><label class="labels">Country</label><input type="text" class="form-control" placeholder="country" value=""></div>
                    <div class="col-md-6"><label class="labels">State/Region</label><input type="text" class="form-control" value="" placeholder="state"></div>
                </div>
                <div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="button">Save Profile</button></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center experience"><span>Edit Experience</span><span class="border px-3 p-1 add-experience"><i class="fa fa-plus"></i>&nbsp;Experience</span></div><br>
                <div class="col-md-12"><label class="labels">Experience in Designing</label><input type="text" class="form-control" placeholder="experience" value=""></div> <br>
                <div class="col-md-12"><label class="labels">Additional Details</label><input type="text" class="form-control" placeholder="additional details" value=""></div>
            </div>
        </div>
    </div>
</div>
</div>
</div> --}}
<div class="container-fluid">
     <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <!-- Bagian kiri: foto profil -->
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    @if (Auth::user()->profile_photo)
                        <img class="rounded-circle mt-5" width="150px" height="150px"
                            src="{{ asset('storage/' . Auth::user()->profile_photo) }}">
                    @else
                        <img class="rounded-circle mt-5" width="150px"
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}">
                    @endif

                    <span class="font-weight-bold mt-3">{{ $user->name }}</span>
                    <span class="text-black-50">{{ $user->email }}</span>
                </div>
            </div>

            <!-- Bagian tengah: form edit -->
            <div class="col-md-9">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Edit Profile</h4>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mt-2">
                            <!-- Nama -->
                            <div class="col-md-6">
                                <label class="labels">Nama</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}">
                            </div>
                            <!-- Foto profil -->
                            <div class="col-md-6">
                                <label class="labels">Foto Profil</label>
                                <input type="file" name="profile_photo" class="form-control">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <!-- Kategori -->
                            <div class="col-md-6">
                                <label class="labels">Kategori</label>
                                <select name="kategori" class="form-control">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="guru" {{ $user->kategori == 'guru' ? 'selected' : '' }}>Guru</option>
                                    <option value="mahasiswa" {{ $user->kategori == 'mahasiswa' ? 'selected' : '' }}>
                                        Mahasiswa</option>
                                    <option value="tenaga pendidik"
                                        {{ $user->kategori == 'tenaga pendidik' ? 'selected' : '' }}>Tenaga Pendidik
                                    </option>
                                    <option value="dosen" {{ $user->kategori == 'dosen' ? 'selected' : '' }}>Dosen
                                    </option>
                                    <option value="umum" {{ $user->kategori == 'umum' ? 'selected' : '' }}>Umum</option>
                                    <option value="tidak menyebutkan"
                                        {{ $user->kategori == 'tidak menyebutkan' ? 'selected' : '' }}>Tidak Menyebutkan
                                    </option>
                                </select>
                            </div>

                            <!-- Bio -->
                            <div class="col-md-12 mt-3">
                                <label class="labels">Bio</label>
                                <textarea name="bio" class="form-control" rows="4" placeholder="Tuliskan tentang dirimu...">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <button class="btn btn-primary profile-button" type="submit">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
   
@endsection
