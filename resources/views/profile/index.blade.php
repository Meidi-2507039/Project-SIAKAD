@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            @if($user->photo_profile)
                <img src="{{ asset('storage/' . $user->photo_profile) }}" class="rounded-circle mx-auto mb-3" width="120" height="120" style="object-fit: cover;">
            @else
                <i class="bi bi-person-circle text-primary display-1 mb-3"></i>
            @endif
            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
            <p class="text-muted mb-2">{{ $user->email }}</p>
            <span class="badge bg-primary px-3 py-2 mb-3">{{ $user->role }}</span>

            @if($mahasiswa)
                <hr>
                <div class="text-start small">
                    <p class="mb-1"><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                    <p class="mb-1"><strong>Kelas:</strong> {{ $mahasiswa->kelas }}</p>
                    <p class="mb-1"><strong>Prodi:</strong> {{ $mahasiswa->prodi }}</p>
                    <p class="mb-0"><strong>IPK:</strong> {{ $mahasiswa->ipk }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-pencil-square text-primary"></i> Edit Profil</h5>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Foto Profil (jpg/png, maks 2MB)</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                    @if($mahasiswa)
                    <div class="col-md-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" value="{{ $mahasiswa->nik }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" value="{{ $mahasiswa->kelas }}" class="form-control">
                    </div>
                    @endif
                </div>
                <button class="btn btn-primary mt-3"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </form>
        </div>

        <div class="card card-modern p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-lock text-danger"></i> Ganti Password</h5>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_baru_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-danger mt-3"><i class="bi bi-key"></i> Ganti Password</button>
            </form>
        </div>
    </div>
</div>

@endsection