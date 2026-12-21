<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polindra — SIAKAD & E-Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f7fb; color: #1e293b; }
        .navbar-guest { background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%); }
        .navbar-guest .navbar-brand { font-weight: 800; letter-spacing: .4px; }
        .navbar-guest .nav-link { color: rgba(255,255,255,.8) !important; font-weight: 500; }
        .navbar-guest .nav-link:hover { color: #fff !important; }
        .hero { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #fff; padding: 80px 0 60px; position: relative; overflow: hidden; }
        .hero::after { content: ''; position: absolute; right: -80px; bottom: -80px; width: 320px; height: 320px; border-radius: 50%; background: rgba(255,255,255,.06); }
        .hero h1 { font-weight: 800; font-size: 2.6rem; line-height: 1.2; }
        .hero p.lead { color: rgba(255,255,255,.8); max-width: 560px; }
        .stat-card { border: 0; border-radius: 16px; background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,.05); padding: 20px; height: 100%; transition: transform .2s ease; }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 12px; }
        .jurusan-card { border: 0; border-radius: 20px; background: #fff; box-shadow: 0 4px 18px rgba(0,0,0,.05); padding: 28px; height: 100%; }
        .jurusan-icon { font-size: 2.2rem; color: #1e3a8a; margin-bottom: 12px; }
        .prodi-item { border-left: 3px solid #f5b700; padding-left: 14px; margin-bottom: 14px; }
        .prodi-item .badge-jenjang { background: #e0e7ff; color: #1e3a8a; font-weight: 700; padding: 4px 10px; border-radius: 999px; font-size: .7rem; }
        .section-title { font-weight: 800; font-size: 1.6rem; }
        .notice-card { border: 0; border-radius: 16px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.04); padding: 20px; height: 100%; border-left: 4px solid #f59e0b; }
        footer { background: #0f172a; color: rgba(255,255,255,.65); padding: 40px 0 20px; }
        footer a { color: rgba(255,255,255,.8); text-decoration: none; }
        footer a:hover { color: #fff; }
    </style>
</head>
<body>

{{-- NAVBAR PUBLIK --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-guest shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('guest.landing') }}">
            <i class="bi bi-mortarboard-fill text-warning me-2"></i> Polindra
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navGuest">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navGuest">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#jurusan">Jurusan & Prodi</a></li>
                <li class="nav-item"><a class="nav-link" href="#pengumuman">Pengumuman</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-light btn-sm fw-bold px-3" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk SSO / Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">
                    Sistem Informasi Akademik Terpadu
                </span>
                <h1 class="mb-3">Selamat Datang di<br>Politeknik Negeri Indramayu</h1>
                <p class="lead mb-4">
                    Akses layanan akademik, E-Learning, dan informasi kampus dalam satu platform.
                    Silakan masuk menggunakan akun SSO Anda untuk melanjutkan.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg fw-bold px-4 text-primary">
                        <i class="bi bi-shield-lock me-2"></i> Masuk SSO
                    </a>
                    <a href="#jurusan" class="btn btn-outline-light btn-lg px-4">
                        Jelajahi Jurusan
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-mortarboard" style="font-size: 12rem; opacity: .25;"></i>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="container py-5" id="tentang">
    <div class="row g-3">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
                <h3 class="fw-bold mb-0">{{ number_format($stats['mahasiswa']) }}</h3>
                <small class="text-muted fw-bold">Mahasiswa Aktif</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-workspace"></i></div>
                <h3 class="fw-bold mb-0">{{ number_format($stats['dosen']) }}</h3>
                <small class="text-muted fw-bold">Dosen & Tenaga Pengajar</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-book-fill"></i></div>
                <h3 class="fw-bold mb-0">{{ number_format($stats['mata_kuliah']) }}</h3>
                <small class="text-muted fw-bold">Mata Kuliah Terdaftar</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-megaphone-fill"></i></div>
                <h3 class="fw-bold mb-0">{{ number_format($stats['pengumuman']) }}</h3>
                <small class="text-muted fw-bold">Pengumuman Publik</small>
            </div>
        </div>
    </div>
</section>

{{-- JURUSAN & PROGRAM STUDI --}}
<section class="container pb-5" id="jurusan">
    <div class="text-center mb-5">
        <h2 class="section-title">Jurusan &amp; Program Studi</h2>
        <p class="text-muted">Polindra memiliki 3 jurusan utama dengan 12 program studi jenjang D3 dan Sarjana Terapan (D4).</p>
    </div>
    <div class="row g-4">
        @foreach($jurusan as $j)
            <div class="col-lg-4">
                <div class="jurusan-card">
                    <div class="jurusan-icon"><i class="bi {{ $j['ikon'] }}"></i></div>
                    <h5 class="fw-bold mb-3">{{ $j['nama'] }}</h5>
                    @foreach($j['prodi'] as $p)
                        <div class="prodi-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <strong class="small">{{ $p['nama'] }}</strong>
                                <span class="badge-jenjang ms-2">{{ $p['jenjang'] }}</span>
                            </div>
                            <p class="text-muted small mb-0 mt-1">{{ $p['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- PENGUMUMAN PUBLIK --}}
<section class="container pb-5" id="pengumuman">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title mb-1">Pengumuman Terbaru</h2>
            <p class="text-muted mb-0">Informasi resmi yang terbuka untuk publik.</p>
        </div>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @forelse($pengumuman as $item)
            <div class="col-md-4">
                <div class="notice-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">{{ $item->judul }}</h6>
                        <i class="bi bi-pin-angle-fill text-warning"></i>
                    </div>
                    <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($item->isi, 110) }}</p>
                    <small class="text-secondary">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $item->created_at->format('d M Y') }}
                    </small>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info border-0 rounded-4">
                    Belum ada pengumuman publik saat ini.
                </div>
            </div>
        @endforelse
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-2">
                    <i class="bi bi-mortarboard-fill text-warning me-2"></i> Politeknik Negeri Indramayu
                </h5>
                <p class="small mb-0">
                    Jl. Raya Lohbener Lama No. 08, Legok, Kec. Lohbener, Kabupaten Indramayu, Jawa Barat 45252.
                </p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-2">Tautan Cepat</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-1"><a href="#tentang">Tentang Kami</a></li>
                    <li class="mb-1"><a href="#jurusan">Jurusan & Prodi</a></li>
                    <li class="mb-1"><a href="#pengumuman">Pengumuman</a></li>
                    <li><a href="{{ route('login') }}">Masuk SSO</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-2">Butuh Bantuan?</h6>
                <p class="small mb-0">
                    Hubungi UPA TIK atau Bagian Akademik untuk bantuan akun dan layanan akademik.
                </p>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center small">
            &copy; {{ date('Y') }} Politeknik Negeri Indramayu — SIAKAD & E-Learning. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>