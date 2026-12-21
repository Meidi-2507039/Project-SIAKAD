@extends('layouts.app')
@section('title', 'Manajemen Kuis Dosen')
@section('content')

<h4 class="fw-bold mb-3"><i class="bi bi-patch-question text-info"></i> Manajemen Kuis</h4>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Buat Kuis Baru</h5>
            <form method="POST" action="{{ route('dosen.kuis.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select" required>
                        <option value="">-- Pilih MK --</option>
                        @foreach($mk as $m)
                            <option value="{{ $m->id }}">{{ $m->kode_mk }} - {{ $m->nama_mk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Judul Kuis</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="durasi_menit" class="form-control" value="15" min="1" max="180" required>
                </div>
                <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Buat Kuis</button>
            </form>
        </div>
    </div>
</div>

@foreach($kuis as $q)
<div class="card card-modern p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h5 class="fw-bold mb-0">{{ $q->judul }}</h5>
            <small class="text-muted">{{ $q->mataKuliah->nama_mk ?? '-' }} | Durasi: {{ $q->durasi_menit }} menit | {{ $q->soal->count() }} soal</small>
        </div>
    </div>

    <form method="POST" action="{{ route('dosen.kuis.soal', $q->id) }}" class="row g-2 mb-3 bg-light p-3 rounded">
        @csrf
        <div class="col-12"><input type="text" name="pertanyaan" class="form-control" placeholder="Pertanyaan" required></div>
        <div class="col-md-3"><input type="text" name="pilihan_a" class="form-control" placeholder="Pilihan A" required></div>
        <div class="col-md-3"><input type="text" name="pilihan_b" class="form-control" placeholder="Pilihan B" required></div>
        <div class="col-md-3"><input type="text" name="pilihan_c" class="form-control" placeholder="Pilihan C" required></div>
        <div class="col-md-3"><input type="text" name="pilihan_d" class="form-control" placeholder="Pilihan D" required></div>
        <div class="col-md-2">
            <select name="jawaban_benar" class="form-select" required>
                <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-warning w-100">Tambah Soal</button></div>
    </form>

    <ul class="list-group mb-3">
        @foreach($q->soal as $s)
            <li class="list-group-item">
                <strong>{{ $s->pertanyaan }}</strong><br>
                <small>A. {{ $s->pilihan_a }} | B. {{ $s->pilihan_b }} | C. {{ $s->pilihan_c }} | D. {{ $s->pilihan_d }} | <b>Jawaban: {{ $s->jawaban_benar }}</b></small>
            </li>
        @endforeach
    </ul>

    <h6 class="fw-bold">Hasil Mahasiswa:</h6>
    <ul>
        @forelse($q->hasil as $h)
            <li>{{ $h->mahasiswa->user->name ?? '-' }} — Skor: <b>{{ $h->skor }}</b></li>
        @empty
            <li class="text-muted">Belum ada yang mengerjakan.</li>
        @endforelse
    </ul>
</div>
@endforeach
@endsection