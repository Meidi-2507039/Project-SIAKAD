@extends('layouts.app')
@section('title', $krs->mataKuliah->nama_mk ?? 'Kelas')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">{{ $krs->mataKuliah->nama_mk ?? '-' }}</h4>
        <p class="text-muted mb-0">
            {{ $krs->mataKuliah->kode_mk ?? '-' }} — {{ $krs->mataKuliah->sks ?? 0 }} SKS |
            Dosen: <b>{{ $krs->mataKuliah->dosen->user->name ?? '-' }}</b>
        </p>
    </div>
    <a href="{{ route('elearning.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-3">
    {{-- PRESENSI (Mahasiswa HANYA MELIHAT) --}}
    <div class="col-md-6">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check text-success"></i> Rekap Presensi Anda</h5>
            <div class="table-responsive" style="max-height: 350px;">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Pertemuan</th><th>Tanggal</th><th>Status</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 16; $i++)
                            @php $p = $krs->presensi->where('pertemuan_ke', $i)->first(); @endphp
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $p->tanggal ?? '-' }}</td>
                                <td>
                                    @if($p)
                                        <span class="badge rounded-pill {{ $p->status === 'hadir' ? 'bg-success' : ($p->status === 'izin' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted rounded-pill">Belum</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $p->keterangan ?? '-' }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MATERI (Dengan Tombol Download Aman) --}}
    <div class="col-md-6">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-text text-primary"></i> Materi Pembelajaran</h5>
            <ul class="list-group list-group-flush">
                @forelse($krs->mataKuliah->materi as $m)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-file-earmark-pdf text-danger"></i> {{ $m->judul }}
                            <br><small class="text-muted">SHA256: {{ Str::limit($m->file_hash, 12) }}</small>
                        </div>
                        <a href="{{ route('elearning.materi.download', $m->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada materi.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- KUIS --}}
    <div class="col-md-12">
        <div class="card card-modern p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-patch-question text-info"></i> Kuis Kelas</h5>
            <ul class="list-group list-group-flush">
                @forelse($krs->mataKuliah->kuis as $q)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $q->judul }}</div>
                            <small class="text-muted">{{ $q->deskripsi }}</small> | Durasi: {{ $q->durasi_menit }} menit
                        </div>
                        @php
                            $hasil = \App\Models\HasilKuis::where('kuis_id', $q->id)
                                ->where('mahasiswa_id', $krs->mahasiswa_id)->first();
                        @endphp
                        @if($hasil)
                            <span class="badge bg-success px-3 py-2">Skor: {{ $hasil->skor }}</span>
                        @else
                            <a href="{{ route('kuis.kerjakan', $q->id) }}" class="btn btn-sm btn-info text-white">Kerjakan Kuis</a>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada kuis.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- TUGAS (dengan status pengumpulan, nilai & feedback) --}}
    <div class="col-md-12">
        <div class="card card-modern p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check text-warning"></i> Tugas Kelas</h5>
            <ul class="list-group list-group-flush">
                @forelse($krs->mataKuliah->tugas as $t)
                    @php
                        $pengumpulanSaya = $t->pengumpulan->where('mahasiswa_id', $krs->mahasiswa_id)->first();
                    @endphp
                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="fw-bold">{{ $t->judul }}</div>
                            <small class="text-muted">{{ $t->instruksi }}</small><br>
                            <small class="text-danger">Deadline: {{ $t->deadline }}</small>
                            @if($pengumpulanSaya)
                                <br>
                                <span class="badge bg-success">Terkumpul</span>
                                @if($pengumpulanSaya->nilai !== null)
                                    <span class="badge bg-primary">Nilai: {{ $pengumpulanSaya->nilai }}</span>
                                @endif
                                @if($pengumpulanSaya->feedback)
                                    <div class="small text-muted mt-1">Feedback: {{ $pengumpulanSaya->feedback }}</div>
                                @endif
                            @else
                                <br><span class="badge bg-danger">Belum Dikumpulkan</span>
                            @endif
                        </div>
                        @if(!$pengumpulanSaya || $pengumpulanSaya->nilai === null)
                        <form method="POST" action="{{ route('elearning.kumpul', $t->id) }}" enctype="multipart/form-data" class="d-flex gap-1">
                            @csrf
                            <input type="file" name="file" class="form-control form-control-sm" style="width:200px" required>
                            <button class="btn btn-sm btn-primary">Kumpul</button>
                        </form>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada tugas.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection