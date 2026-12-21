@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-megaphone text-primary"></i> Pengumuman Kampus & Kelas</h4>

@if(in_array(auth()->user()->role, ['admin','super_admin','dosen']))
<div class="card card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3">Buat Pengumuman Baru</h5>
    <form method="POST" action="{{ route('pengumuman.store') }}">
        @csrf
        <div class="row g-2">
            <div class="col-md-4"><input type="text" name="judul" class="form-control" placeholder="Judul Pengumuman" required></div>
            <div class="col-md-3">
                <select name="target_role" class="form-select">
                    <option value="all">Semua</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="mata_kuliah_id" class="form-select">
                    <option value="">- Umum / Kampus -</option>
                    @foreach($mataKuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->nama_mk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12"><textarea name="isi" class="form-control" rows="2" placeholder="Isi pengumuman..." required></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Publikasikan</button></div>
        </div>
    </form>
</div>
@endif

@forelse($pengumuman as $p)
    <div class="card card-modern p-4 mb-3">
        <div class="d-flex justify-content-between">
            <h5 class="fw-bold mb-1">{{ $p->judul }}</h5>
            <span class="badge bg-secondary">{{ $p->target_role }}</span>
        </div>
        <p class="text-muted small mb-2">Oleh: {{ $p->user->name ?? '-' }} ({{ $p->user->role ?? '-' }}) | {{ $p->created_at }}</p>
        <p class="mb-0">{{ $p->isi }}</p>
        @if($p->mataKuliah)
            <small class="text-primary mt-1 d-block">Kelas: {{ $p->mataKuliah->nama_mk }}</small>
        @endif
    </div>
@empty
    <div class="alert alert-info">Belum ada pengumuman.</div>
@endforelse
@endsection