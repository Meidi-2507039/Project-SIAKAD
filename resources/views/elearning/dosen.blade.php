@extends('layouts.app')
@section('title', 'Manajemen E-Learning Dosen')
@section('content')

<h4 class="fw-bold mb-3"><i class="bi bi-cloud-upload text-primary"></i> Manajemen E-Learning (Dosen)</h4>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Upload Materi</h5>
            <form method="POST" action="{{ route('dosen.materi.store') }}" enctype="multipart/form-data">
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
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">File (pdf/doc/ppt, maks 5MB)</label>
                    <input type="file" name="file" class="form-control" required>
                </div>
                <button class="btn btn-primary"><i class="bi bi-upload"></i> Upload Aman</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Buat Tugas Baru</h5>
            <form method="POST" action="{{ route('dosen.tugas.store') }}">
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
                    <label class="form-label">Judul Tugas</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Instruksi</label>
                    <textarea name="instruksi" class="form-control" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Deadline</label>
                    <input type="datetime-local" name="deadline" class="form-control" required>
                </div>
                <button class="btn btn-warning"><i class="bi bi-plus-circle"></i> Buat Tugas</button>
            </form>
        </div>
    </div>
</div>

{{-- PRESENSI MAHASISWA (DOSEN YANG INPUT) --}}
<div class="card card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check text-success"></i> Input Presensi Mahasiswa</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Mahasiswa</th><th>MK</th><th>Pertemuan & Status</th></tr>
            </thead>
            <tbody>
            @forelse($krsList as $k)
                <tr>
                    <td class="fw-bold">{{ $k->mahasiswa->user->name ?? '-' }} ({{ $k->mahasiswa->nim ?? '-' }})</td>
                    <td>{{ $k->mataKuliah->nama_mk ?? '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('elearning.presensi', $k->id) }}" class="d-flex gap-1 flex-wrap">
                            @csrf
                            <input type="number" name="pertemuan_ke" class="form-control form-control-sm" style="width:90px" placeholder="Pertemuan" min="1" max="16" required>
                            <select name="status" class="form-select form-select-sm" style="width:110px" required>
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alpha">Alpha</option>
                            </select>
                            <input type="text" name="keterangan" class="form-control form-control-sm" style="width:150px" placeholder="Keterangan (opsional)">
                            <button class="btn btn-sm btn-success">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada mahasiswa di kelas Anda.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PENILAIAN TUGAS MAHASISWA --}}
<div class="card card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check text-warning"></i> Penilaian & Feedback Tugas</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Judul Tugas</th><th>Mahasiswa</th><th>File</th><th>Nilai & Feedback</th></tr>
            </thead>
            <tbody>
            @forelse($tugass as $t)
                @forelse($t->pengumpulan as $p)
                <tr>
                    <td class="fw-bold">{{ $t->judul }}</td>
                    <td>{{ $p->mahasiswa->user->name ?? '-' }}</td>
                    <td><span class="badge bg-light text-dark border">SHA256: {{ Str::limit($p->file_hash, 10) }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('dosen.pengumpulan.nilai', $p->id) }}" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="nilai" value="{{ $p->nilai }}" class="form-control form-control-sm" style="width:80px" placeholder="0-100" min="0" max="100" required>
                            <input type="text" name="feedback" value="{{ $p->feedback }}" class="form-control form-control-sm" style="width:180px" placeholder="Feedback">
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
                @empty
                @endforelse
            @empty
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada tugas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- DAFTAR MATERI & TUGAS --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="card card-modern p-0">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0">Daftar Materi Terunggah</h6></div>
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Judul</th><th>MK</th><th>Hash SHA-256</th></tr></thead>
                <tbody>
                @forelse($materis as $m)
                    <tr>
                        <td class="fw-bold">{{ $m->judul }}</td>
                        <td>{{ $m->mataKuliah->nama_mk ?? '-' }}</td>
                        <td><code class="small">{{ Str::limit($m->file_hash, 15) }}</code></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada materi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection