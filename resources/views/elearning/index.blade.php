@extends('layouts.app')

@section('title', 'E-Learning')

@section('content')
<div class="container py-2">
    <div class="row g-3">
        @forelse($krs as $k)
            @php
                $mk = $k->mataKuliah;
                $dosenName = $mk->dosen->user->name ?? 'Dosen Pengampu';
            @endphp
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background:#fff; border-left: 4px solid {{ $k->persen_hadir > 50 ? '#198754' : '#e9ecef' }};">
                    
                    {{-- Judul & Prodi --}}
                    <h5 class="fw-bold mb-1 text-dark">{{ $mk->nama_mk }} (22)</h5>
                    <p class="text-muted small mb-3">{{ $mk->prodi }}</p>

                    {{-- Jenis Kelas --}}
                    @if($mk->jenis_kelas)
                        <div class="mb-2">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-1">
                                <i class="bi bi-journal-bookmark-fill me-1"></i> {{ $mk->jenis_kelas }}
                            </span>
                        </div>
                    @else
                        <p class="fst-italic text-muted small mb-2" style="color:#9aa0a6;">Jenis kelas tidak tersedia</p>
                    @endif

                    {{-- Dosen --}}
                    <div class="d-flex align-items-center text-secondary small mb-2">
                        <i class="bi bi-person-fill me-2"></i>
                        <span>{{ $dosenName }}</span>
                    </div>

                    {{-- Jadwal --}}
                    <div class="d-flex align-items-center text-secondary small mb-3">
                        <i class="bi bi-calendar-event me-2"></i>
                        <span>
                            {{ $k->label_jadwal }}
                        </span>
                    </div>

                    <hr class="my-3 text-muted opacity-25">

                    {{-- Kehadiran & Progress Bar --}}
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <div>
                            <strong>Kehadiran:</strong> {{ $k->hadir_sesi }} dari {{ $k->total_sesi }} sesi
                            <i class="bi bi-info-circle text-muted ms-1" title="Total kehadiran dari presensi dosen"></i>
                        </div>
                        <strong>{{ $k->persen_hadir }}%</strong>
                    </div>
                    <div class="progress mb-3" style="height: 7px; border-radius: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar"
                             style="width: {{ $k->persen_hadir }}%; border-radius: 10px;"
                             aria-valuenow="{{ $k->persen_hadir }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    {{-- Tombol Masuk Kelas --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            <i class="bi bi-file-earmark-text me-1"></i> {{ $mk->materi->count() }} Materi |
                            <i class="bi bi-clipboard-check me-1"></i> {{ $mk->tugas->count() }} Tugas
                        </small>
                        <a href="{{ route('elearning.matakuliah', $k->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            Masuk Kelas <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info card-modern">
                    Anda belum mengambil mata kuliah. Silakan isi KRS terlebih dahulu.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection