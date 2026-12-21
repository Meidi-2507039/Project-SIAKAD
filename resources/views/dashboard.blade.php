@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- ================= MAHASISWA ================= --}}
@if(auth()->user()->role === 'mahasiswa')
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card card-modern p-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="fw-bold mb-1">Hai, {{ auth()->user()->name }}</h5>
                        <p class="text-muted mb-2">
                            NIM: <b>{{ $mahasiswa->nim ?? '-' }}</b> | Kelas: <b>{{ $mahasiswa->kelas ?? '-' }}</b> | Prodi: <b>{{ $mahasiswa->prodi ?? '-' }}</b>
                        </p>
                        <span class="badge bg-primary px-3 py-2">Semester 3</span>
                        <span class="badge bg-success px-3 py-2">IPK {{ number_format($mahasiswa->ipk ?? 0, 2) }}</span>
                    </div>
                    <i class="bi bi-mortarboard display-3 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern p-4 h-100">
                <h6 class="text-muted fw-bold">Total Tagihan UKT</h6>
                @if($ukt && $ukt->status === 'lunas')
                    <h4 class="fw-bold text-success mb-1">LUNAS</h4>
                    <small class="text-muted">Terima kasih telah melunasi tagihan.</small>
                @else
                    <h4 class="fw-bold text-danger mb-1">Rp {{ number_format($ukt->nominal ?? 2500000) }}</h4>
                    <small class="text-danger">Segera lakukan pembayaran agar bisa KRS.</small>
                @endif
            </div>
        </div>
    </div>

    <div class="card card-modern p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-calendar2-week text-primary"></i> Jadwal Kuliah Hari Ini ({{ now()->locale('id')->dayName }}, {{ now()->format('d M Y') }})</h5>
            <a href="{{ route('krs.index') }}" class="btn btn-sm btn-outline-primary">Lihat KRS</a>
        </div>
        @if($jadwalHariIni->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Jam</th><th>Mata Kuliah</th><th>SKS</th><th>Ruang</th><th>Pengajar</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalHariIni as $j)
                        <tr>
                            <td class="fw-bold">{{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}</td>
                            <td>{{ $j->mataKuliah->nama_mk }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $j->mataKuliah->sks }} SKS</span></td>
                            <td>{{ $j->ruang }}</td>
                            <td>{{ $j->mataKuliah->dosen->user->name ?? '-' }}</td>
                            <td>
                                @php
                                    $krsMilik = $j->mataKuliah->krs->where('mahasiswa_id', $mahasiswa->id)->first();
                                @endphp
                                @if($krsMilik)
                                    <a href="{{ route('elearning.matakuliah', $krsMilik->id) }}" class="btn btn-sm btn-primary">Masuk Kelas</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">Tidak ada jadwal kuliah hari ini.</p>
        @endif
    </div>

    <div class="card card-modern p-4">
        <h5 class="fw-bold mb-3">MyAcademic</h5>
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <a href="{{ route('krs.index') }}" class="text-decoration-none">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <i class="bi bi-journal-plus fs-1 text-success"></i>
                        <p class="mb-0 mt-2 fw-bold small">Input KRS</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('nilai.mahasiswa') }}" class="text-decoration-none">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <i class="bi bi-award fs-1 text-primary"></i>
                        <p class="mb-0 mt-2 fw-bold small">Exam Result</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('elearning.index') }}" class="text-decoration-none">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <i class="bi bi-laptop fs-1 text-warning"></i>
                        <p class="mb-0 mt-2 fw-bold small">E-Learning</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('profile.index') }}" class="text-decoration-none">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <i class="bi bi-person-badge fs-1 text-info"></i>
                        <p class="mb-0 mt-2 fw-bold small">Profil & KTM</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

{{-- ================= DOSEN ================= --}}
@elseif(auth()->user()->role === 'dosen')
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card card-modern p-4 bg-success text-white">
                <h6>Dosen Pengajar</h6>
                <h3 class="fw-bold">{{ auth()->user()->name }}</h3>
                <p class="mb-0 small">NIDN: {{ $dosens->nidn ?? '-' }} | Prodi: {{ $dosens->prodi ?? '-' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-modern p-4">
                <h6 class="text-muted">Mata Kuliah Diampu</h6>
                <h2 class="fw-bold text-success">{{ $mk_count ?? 0 }}</h2>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('dosen.materi') }}" class="btn btn-sm btn-outline-primary">Upload Materi</a>
                    <a href="{{ route('dosen.nilai') }}" class="btn btn-sm btn-outline-warning">Input Nilai</a>
                    <a href="{{ route('dosen.kuis') }}" class="btn btn-sm btn-outline-info">Manajemen Kuis</a>
                </div>
            </div>
        </div>
    </div>

{{-- ================= SUPER ADMIN ================= --}}
@elseif(auth()->user()->role === 'super_admin')
    <div class="alert alert-primary border-0 rounded-4">
        <i class="bi bi-shield-lock-fill me-2"></i>
        <strong>Super Admin (UPA TIK)</strong> — Akses penuh: kelola pengguna, audit trail, backup, integrasi sistem.
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card card-modern p-3 bg-primary text-white"><h6>Total User</h6><h2 class="fw-bold mb-0">{{ $total_users ?? 0 }}</h2></div></div>
        <div class="col-md-3"><div class="card card-modern p-3 bg-success text-white"><h6>Total Mahasiswa</h6><h2 class="fw-bold mb-0">{{ $total_mahasiswa ?? 0 }}</h2></div></div>
        <div class="col-md-3"><div class="card card-modern p-3 bg-warning text-dark"><h6>Total Dosen</h6><h2 class="fw-bold mb-0">{{ $total_dosen ?? 0 }}</h2></div></div>
        <div class="col-md-3"><div class="card card-modern p-3 bg-dark text-white"><h6>Total Log</h6><h2 class="fw-bold mb-0">{{ $total_log ?? 0 }}</h2></div></div>
    </div>
    <div class="card card-modern p-4">
        <h5 class="fw-bold mb-3">Pintasan Super Admin</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('superadmin.users') }}" class="btn btn-danger"><i class="bi bi-people-fill me-1"></i> Kelola Pengguna</a>
            <a href="{{ route('admin.log') }}" class="btn btn-dark"><i class="bi bi-shield-check me-1"></i> Audit Trail</a>
            <a href="{{ route('admin.ukt') }}" class="btn btn-outline-primary"><i class="bi bi-cash-coin me-1"></i> Verifikasi UKT</a>
            <a href="{{ route('akademik.mata_kuliah') }}" class="btn btn-outline-success"><i class="bi bi-book-fill me-1"></i> Mata Kuliah</a>
            <a href="{{ route('akademik.jadwal') }}" class="btn btn-outline-warning"><i class="bi bi-calendar-week-fill me-1"></i> Jadwal</a>
            <a href="{{ route('admin.pmb.index') }}" class="btn btn-outline-info"><i class="bi bi-person-plus-fill me-1"></i> Data PMB</a>
        </div>
    </div>

{{-- ================= ADMIN PER UNIT ================= --}}
@elseif(auth()->user()->role === 'admin')
    @php $unit = auth()->user()->unit; @endphp

    @if($unit === 'keuangan')
        <div class="alert alert-success border-0 rounded-4">
            <i class="bi bi-cash-coin me-2"></i> <strong>Admin Keuangan</strong> — Verifikasi pembayaran UKT mahasiswa.
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card card-modern p-3 bg-primary text-white"><h6>Total Tagihan</h6><h2 class="fw-bold mb-0">{{ $total_tagihan ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-success text-white"><h6>Lunas</h6><h2 class="fw-bold mb-0">{{ $lunas ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-danger text-white"><h6>Belum Lunas</h6><h2 class="fw-bold mb-0">{{ $belum_lunas ?? 0 }}</h2></div></div>
        </div>
        <div class="card card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Tagihan Belum Lunas Terbaru</h5>
                <a href="{{ route('admin.ukt') }}" class="btn btn-sm btn-primary">Buka Halaman Verifikasi UKT</a>
            </div>
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Mahasiswa</th><th>Semester</th><th>Nominal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($tagihan_pending ?? [] as $t)
                        <tr>
                            <td>{{ $t->mahasiswa->user->name ?? '-' }} ({{ $t->mahasiswa->nim ?? '-' }})</td>
                            <td>{{ $t->semester }}</td>
                            <td>Rp {{ number_format($t->nominal) }}</td>
                            <td><span class="badge bg-danger">{{ $t->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Semua tagihan sudah lunas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @elseif($unit === 'akademik')
        <div class="alert alert-primary border-0 rounded-4">
            <i class="bi bi-journal-check me-2"></i> <strong>Admin Akademik (BAAK)</strong> — Atur jadwal pengisian KRS & input nilai.
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="card card-modern p-3"><h6 class="text-muted">Total KRS</h6><h2 class="fw-bold mb-0">{{ $total_krs ?? 0 }}</h2></div></div>
            <div class="col-md-3"><div class="card card-modern p-3"><h6 class="text-muted">Mahasiswa Aktif</h6><h2 class="fw-bold mb-0">{{ $mahasiswa_aktif ?? 0 }}</h2></div></div>
            <div class="col-md-3"><div class="card card-modern p-3 {{ ($buka_krs ?? false) ? 'bg-success text-white' : 'bg-danger text-white' }}"><h6>Status KRS</h6><h3 class="fw-bold mb-0">{{ ($buka_krs ?? false) ? 'BUKA' : 'TUTUP' }}</h3></div></div>
            <div class="col-md-3"><div class="card card-modern p-3 {{ ($buka_nilai ?? false) ? 'bg-success text-white' : 'bg-danger text-white' }}"><h6>Status Input Nilai</h6><h3 class="fw-bold mb-0">{{ ($buka_nilai ?? false) ? 'BUKA' : 'TUTUP' }}</h3></div></div>
        </div>
        <div class="card card-modern p-4">
            <h5 class="fw-bold mb-3">Kontrol Jadwal</h5>
            <div class="d-flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.toggle.krs') }}">
                    @csrf
                    <button class="btn btn-primary"><i class="bi bi-toggle-on me-1"></i> Toggle Buka/Tutup KRS</button>
                </form>
                <form method="POST" action="{{ route('admin.toggle.nilai') }}">
                    @csrf
                    <button class="btn btn-warning"><i class="bi bi-toggle-on me-1"></i> Toggle Buka/Tutup Input Nilai</button>
                </form>
            </div>
        </div>

    @elseif($unit === 'prodi')
        <div class="alert alert-info border-0 rounded-4">
            <i class="bi bi-mortarboard me-2"></i> <strong>Admin Prodi</strong> — Kelola kurikulum, mata kuliah, dan jadwal.
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card card-modern p-3 bg-primary text-white"><h6>Total Mata Kuliah</h6><h2 class="fw-bold mb-0">{{ $total_mk ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-success text-white"><h6>Total Jadwal</h6><h2 class="fw-bold mb-0">{{ $total_jadwal ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-warning text-dark"><h6>Total Dosen</h6><h2 class="fw-bold mb-0">{{ $total_dosen ?? 0 }}</h2></div></div>
        </div>
        <div class="card card-modern p-4">
            <h5 class="fw-bold mb-3">Menu Prodi</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('akademik.mata_kuliah') }}" class="btn btn-primary"><i class="bi bi-book-fill me-1"></i> Kelola Mata Kuliah</a>
                <a href="{{ route('akademik.jadwal') }}" class="btn btn-success"><i class="bi bi-calendar-week-fill me-1"></i> Kelola Jadwal Kuliah</a>
            </div>
        </div>

    @elseif($unit === 'kepegawaian')
        <div class="alert alert-secondary border-0 rounded-4">
            <i class="bi bi-person-badge me-2"></i> <strong>Admin Kepegawaian</strong> — Data dosen dan tenaga kependidikan.
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card card-modern p-4">
                    <h5 class="fw-bold mb-3">Daftar Dosen ({{ isset($total_dosen) && is_countable($total_dosen) ? count($total_dosen) : 0 }})</h5>
                    <ul class="list-group list-group-flush">
                        @forelse(($total_dosen ?? collect()) as $d)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $d->user->name ?? '-' }}</span>
                                <small class="text-muted">{{ $d->nidn ?? '-' }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada data dosen.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-modern p-4">
                    <h5 class="fw-bold mb-3">Daftar Pegawai/Tendik ({{ isset($total_pegawai) && is_countable($total_pegawai) ? count($total_pegawai) : 0 }})</h5>
                    <ul class="list-group list-group-flush">
                        @forelse(($total_pegawai ?? collect()) as $p)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $p->user->name ?? '-' }}</span>
                                <small class="text-muted">{{ $p->unit_kerja ?? '-' }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada data pegawai.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    @elseif($unit === 'pmb')
        <div class="alert alert-warning border-0 rounded-4">
            <i class="bi bi-person-plus-fill me-2"></i> <strong>Admin PMB</strong> — Kelola data pendaftar mahasiswa baru.
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card card-modern p-3 bg-primary text-white"><h6>Total Pendaftar</h6><h2 class="fw-bold mb-0">{{ $total_pendaftar ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-success text-white"><h6>Lulus</h6><h2 class="fw-bold mb-0">{{ $lulus ?? 0 }}</h2></div></div>
            <div class="col-md-4"><div class="card card-modern p-3 bg-secondary text-white"><h6>Pending</h6><h2 class="fw-bold mb-0">{{ $pending ?? 0 }}</h2></div></div>
        </div>
        <div class="card card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pendaftar Terbaru</h5>
                <a href="{{ route('admin.pmb.index') }}" class="btn btn-sm btn-primary">Kelola Data PMB</a>
            </div>
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>No Pendaftaran</th><th>Nama</th><th>Prodi</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse(($terbaru ?? []) as $p)
                        <tr>
                            <td>{{ $p->no_pendaftaran }}</td>
                            <td>{{ $p->nama_lengkap }}</td>
                            <td>{{ $p->prodi_pilihan }}</td>
                            <td><span class="badge bg-secondary">{{ $p->status_seleksi }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @else
        <div class="alert alert-secondary border-0 rounded-4">
            <i class="bi bi-person-badge me-2"></i> <strong>Admin</strong> — Unit: {{ auth()->user()->unit ?? '-' }}
        </div>
    @endif

{{-- ================= PIMPINAN (READ ONLY - TANPA TOMBOL ADMIN) ================= --}}
@elseif(auth()->user()->role === 'pimpinan')
    <div class="alert alert-dark border-0 rounded-4">
        <i class="bi bi-bar-chart-line-fill me-2"></i>
        <strong>Pimpinan</strong> — Dashboard ringkasan eksekutif (hanya baca / read-only).
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-primary text-white">
                <h6>Total Mahasiswa</h6>
                <h2 class="fw-bold mb-0">{{ $total_mahasiswa ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-success text-white">
                <h6>Total Dosen</h6>
                <h2 class="fw-bold mb-0">{{ $total_dosen ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-warning text-dark">
                <h6>Total Mata Kuliah</h6>
                <h2 class="fw-bold mb-0">{{ $total_mk ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-danger text-white">
                <h6>UKT Belum Lunas</h6>
                <h2 class="fw-bold mb-0">{{ $total_ukt_belum ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-modern p-4 h-100">
                <h6 class="text-muted">Mahasiswa Belum Isi KRS</h6>
                <h3 class="fw-bold text-warning mb-0">{{ $mahasiswa_belum_krs ?? 0 }}</h3>
                <small class="text-muted">Berdasarkan data KRS semester berjalan.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern p-4 h-100">
                <h6 class="text-muted">Total Pendaftar PMB</h6>
                <h3 class="fw-bold text-primary mb-0">{{ $total_pendaftar ?? 0 }}</h3>
                <small class="text-muted">Data pendaftar masuk.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern p-4 h-100">
                <h6 class="text-muted">Total Aktivitas Sistem</h6>
                <h3 class="fw-bold text-dark mb-0">{{ $total_log ?? 0 }}</h3>
                <small class="text-muted">Tercatat di audit trail.</small>
            </div>
        </div>
    </div>
@endif

@endsection