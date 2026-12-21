@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

@if(auth()->user()->role === 'mahasiswa')
    {{-- DASHBOARD MAHASISWA (Gaya SIAKAD/EdLink) --}}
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

    {{-- Jadwal Kuliah Hari Ini --}}
    <div class="card card-modern p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-calendar2-week text-primary"></i> Jadwal Kuliah Hari Ini ({{ now()->locale('id')->dayName }}, {{ now()->format('d M Y') }})</h5>
            <a href="{{ route('krs.index') }}" class="btn btn-sm btn-outline-primary">Lihat KRS</a>
        </div>
        @if($jadwalHariIni->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jam</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Ruang</th>
                            <th>Pengajar</th>
                            <th>Aksi</th>
                        </tr>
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

    {{-- MyAcademic / Akses Cepat --}}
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

@elseif(auth()->user()->role === 'dosen')
    {{-- DASHBOARD DOSEN --}}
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
                <h2 class="fw-bold text-success">{{ $mk_count }}</h2>
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('dosen.materi') }}" class="btn btn-sm btn-outline-primary">Upload Materi</a>
                    <a href="{{ route('dosen.nilai') }}" class="btn btn-sm btn-outline-warning">Input Nilai</a>
                </div>
            </div>
        </div>
    </div>

@else
    {{-- DASHBOARD ADMIN / SUPER ADMIN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-primary text-white">
                <h6>Total Mahasiswa</h6>
                <h2 class="fw-bold">{{ $total_mahasiswa ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-success text-white">
                <h6>Total Dosen</h6>
                <h2 class="fw-bold">{{ $total_dosen ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-warning text-dark">
                <h6>Total Mata Kuliah</h6>
                <h2 class="fw-bold">{{ $total_mk ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-modern p-4 bg-dark text-white">
                <h6>Log Aktivitas</h6>
                <h2 class="fw-bold">{{ $total_log ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="card card-modern p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock"></i> Kontrol Keamanan & Akademik</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.log') }}" class="btn btn-outline-dark"><i class="bi bi-journal-text"></i> Audit Trail</a>
            <a href="{{ route('admin.ukt') }}" class="btn btn-outline-primary"><i class="bi bi-cash-coin"></i> Verifikasi UKT</a>
            <form method="POST" action="{{ route('admin.toggle.nilai') }}" class="d-inline">
                @csrf
                <button class="btn btn-warning"><i class="bi bi-lock"></i> Toggle Jadwal Input Nilai</button>
            </form>
            @if(auth()->user()->role === 'super_admin')
                <a href="{{ route('superadmin.users') }}" class="btn btn-danger"><i class="bi bi-people"></i> Kelola User</a>
            @endif
        </div>
    </div>
@endif

@endsection