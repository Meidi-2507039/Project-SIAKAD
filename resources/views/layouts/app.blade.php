<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD Polindra')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-mini-width: 78px;
            --sidebar-bg: linear-gradient(180deg, #1e3a8a 0%, #172554 100%);
        }
        body { background-color: #f5f7fb; font-family: 'Segoe UI', Arial, sans-serif; overflow-x: hidden; }

        .sidebar {
            width: var(--sidebar-width); height: 100vh; height: 100dvh;
            background: var(--sidebar-bg); color: #fff;
            position: fixed; top: 0; left: 0; z-index: 1040;
            display: flex; flex-direction: column; overflow: hidden;
            box-shadow: 4px 0 18px rgba(15,23,42,.15);
            transition: width .28s ease, transform .28s ease;
        }
        .sidebar-brand {
            padding: 18px 20px; font-size: 1.1rem; font-weight: 800; color: #fff;
            text-decoration: none; display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,.1); flex-shrink: 0; white-space: nowrap;
        }
        .sidebar-nav {
            flex: 1 1 auto; overflow-y: auto; overflow-x: hidden;
            padding: 12px 12px 16px; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.25) transparent;
        }
        .sidebar-nav::-webkit-scrollbar { width: 6px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.25); border-radius: 10px; }
        .sidebar-section-title {
            font-size: .68rem; text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,.45); padding: 12px 12px 6px; font-weight: 700; white-space: nowrap;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,.8); text-decoration: none;
            padding: 11px 14px; border-radius: 12px; margin-bottom: 5px;
            font-size: .9rem; font-weight: 500; transition: all .18s ease; white-space: nowrap;
        }
        .sidebar-link i { font-size: 1.15rem; width: 22px; text-align: center; flex-shrink: 0; }
        .sidebar-link:hover { background: rgba(255,255,255,.12); color: #fff; transform: translateX(2px); }
        .sidebar-link.active { background: #fff; color: #1e3a8a; font-weight: 700; box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .sidebar-footer {
            flex-shrink: 0; padding: 12px 14px;
            border-top: 1px solid rgba(255,255,255,.12);
            background: rgba(15,23,42,.35); z-index: 2;
        }
        .user-box { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; min-width: 0; }
        .user-box img, .user-box .avatar-fallback {
            width: 38px; height: 38px; border-radius: 50%; object-fit: cover; flex-shrink: 0;
            background: rgba(255,255,255,.15); display: flex; align-items: center; justify-content: center;
        }
        .user-info { min-width: 0; overflow: hidden; }
        .user-info .u-name { font-weight: 700; font-size: .84rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-info .u-role { font-size: .7rem; color: rgba(255,255,255,.55); text-transform: uppercase; }

        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; transition: margin-left .28s ease; }
        .topbar {
            background: #fff; padding: 12px 24px; box-shadow: 0 1px 8px rgba(0,0,0,.04);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1020; gap: 12px;
        }
        .content-area { padding: 24px; flex-grow: 1; }
        .backdrop { display: none; position: fixed; inset: 0; background: rgba(15,23,42,.45); z-index: 1035; }

        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar { width: var(--sidebar-mini-width); }
            body.sidebar-collapsed .main-wrapper { margin-left: var(--sidebar-mini-width); }
            body.sidebar-collapsed .sidebar-brand span,
            body.sidebar-collapsed .sidebar-section-title,
            body.sidebar-collapsed .sidebar-link .link-text,
            body.sidebar-collapsed .user-info,
            body.sidebar-collapsed .logout-text { display: none !important; }
            body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 18px 8px; }
            body.sidebar-collapsed .sidebar-link { justify-content: center; padding: 12px 0; }
            body.sidebar-collapsed .user-box { justify-content: center; }
            body.sidebar-collapsed .sidebar-footer { padding: 10px 8px; }
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); width: var(--sidebar-width); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0 !important; }
            .backdrop.show { display: block; }
            .content-area { padding: 16px; }
        }

        .card-modern { border: 0; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,.04); background: #fff; }
    </style>
</head>
<body>

@auth
    <div class="backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-mortarboard-fill text-warning fs-4"></i>
            <span>SIAKAD Polindra</span>
        </a>

        <div class="sidebar-nav">
            <div class="sidebar-section-title">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span class="link-text">Dashboard</span>
            </a>
            <a href="{{ route('pengumuman.index') }}" class="sidebar-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone-fill"></i>
                <span class="link-text">Pengumuman</span>
            </a>

            {{-- MAHASISWA --}}
            @if(auth()->user()->role === 'mahasiswa')
                <div class="sidebar-section-title">Akademik</div>
                <a href="{{ route('krs.index') }}" class="sidebar-link {{ request()->routeIs('krs.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span class="link-text">Isi KRS</span>
                </a>
                <a href="{{ route('nilai.mahasiswa') }}" class="sidebar-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="bi bi-award-fill"></i>
                    <span class="link-text">KHS & Nilai</span>
                </a>
                <a href="{{ route('elearning.index') }}" class="sidebar-link {{ request()->routeIs('elearning.*') || request()->routeIs('kuis.*') ? 'active' : '' }}">
                    <i class="bi bi-laptop-fill"></i>
                    <span class="link-text">E-Learning</span>
                </a>

            {{-- DOSEN --}}
            @elseif(auth()->user()->role === 'dosen')
                <div class="sidebar-section-title">Perkuliahan</div>
                <a href="{{ route('dosen.materi') }}" class="sidebar-link {{ request()->routeIs('dosen.materi') ? 'active' : '' }}">
                    <i class="bi bi-cloud-upload-fill"></i>
                    <span class="link-text">Materi & Presensi</span>
                </a>
                <a href="{{ route('dosen.nilai') }}" class="sidebar-link {{ request()->routeIs('dosen.nilai') ? 'active' : '' }}">
                    <i class="bi bi-pencil-square"></i>
                    <span class="link-text">Input Nilai</span>
                </a>
                <a href="{{ route('dosen.kuis') }}" class="sidebar-link {{ request()->routeIs('dosen.kuis') ? 'active' : '' }}">
                    <i class="bi bi-patch-question-fill"></i>
                    <span class="link-text">Manajemen Kuis</span>
                </a>

            {{-- SUPER ADMIN (UPA TIK) --}}
            @elseif(auth()->user()->role === 'super_admin')
                <div class="sidebar-section-title">Super Admin (UPA TIK)</div>
                <a href="{{ route('superadmin.users') }}" class="sidebar-link {{ request()->routeIs('superadmin.users') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span class="link-text">Kelola Pengguna</span>
                </a>
                <a href="{{ route('admin.log') }}" class="sidebar-link {{ request()->routeIs('admin.log') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i>
                    <span class="link-text">Audit Trail</span>
                </a>
                <a href="{{ route('admin.ukt') }}" class="sidebar-link {{ request()->routeIs('admin.ukt') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i>
                    <span class="link-text">Verifikasi UKT</span>
                </a>
                <a href="{{ route('akademik.mata_kuliah') }}" class="sidebar-link {{ request()->routeIs('akademik.mata_kuliah*') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i>
                    <span class="link-text">Mata Kuliah</span>
                </a>
                <a href="{{ route('akademik.jadwal') }}" class="sidebar-link {{ request()->routeIs('akademik.jadwal*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week-fill"></i>
                    <span class="link-text">Jadwal Kuliah</span>
                </a>
                <a href="{{ route('admin.pmb.index') }}" class="sidebar-link {{ request()->routeIs('admin.pmb.*') ? 'active' : '' }}">
                    <i class="bi bi-person-plus-fill"></i>
                    <span class="link-text">Data PMB</span>
                </a>

            {{-- ADMIN PER UNIT --}}
            @elseif(auth()->user()->role === 'admin')
                <div class="sidebar-section-title">Administrasi ({{ strtoupper(auth()->user()->unit ?? '-') }})</div>

                @if(auth()->user()->unit === 'keuangan')
                    <a href="{{ route('admin.ukt') }}" class="sidebar-link {{ request()->routeIs('admin.ukt') ? 'active' : '' }}">
                        <i class="bi bi-cash-coin"></i>
                        <span class="link-text">Verifikasi UKT</span>
                    </a>
                @elseif(auth()->user()->unit === 'prodi')
                    <a href="{{ route('akademik.mata_kuliah') }}" class="sidebar-link {{ request()->routeIs('akademik.mata_kuliah*') ? 'active' : '' }}">
                        <i class="bi bi-book-fill"></i>
                        <span class="link-text">Mata Kuliah</span>
                    </a>
                    <a href="{{ route('akademik.jadwal') }}" class="sidebar-link {{ request()->routeIs('akademik.jadwal*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span class="link-text">Jadwal Kuliah</span>
                    </a>
                @elseif(auth()->user()->unit === 'pmb')
                    <a href="{{ route('admin.pmb.index') }}" class="sidebar-link {{ request()->routeIs('admin.pmb.*') ? 'active' : '' }}">
                        <i class="bi bi-person-plus-fill"></i>
                        <span class="link-text">Data PMB</span>
                    </a>
                @elseif(auth()->user()->unit === 'akademik')
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="bi bi-toggle-on"></i>
                        <span class="link-text">Kontrol Akademik</span>
                    </a>
                @elseif(auth()->user()->unit === 'kepegawaian')
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="bi bi-person-badge-fill"></i>
                        <span class="link-text">Data Kepegawaian</span>
                    </a>
                @endif

            {{-- PIMPINAN (READ ONLY) --}}
            @elseif(auth()->user()->role === 'pimpinan')
                {{-- Pimpinan tidak memiliki menu Administrasi, cukup Menu Utama & Profil --}}
            @endif

            <div class="sidebar-section-title">Akun</div>
            <a href="{{ route('profile.index') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i>
                <span class="link-text">Profil Saya</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-box">
                @if(auth()->user()->photo_profile)
                    <img src="{{ asset('storage/' . auth()->user()->photo_profile) }}" alt="Avatar">
                @else
                    <div class="avatar-fallback"><i class="bi bi-person-fill text-white fs-5"></i></div>
                @endif
                <div class="user-info">
                    <div class="u-name">{{ auth()->user()->name }}</div>
                    <div class="u-role">{{ auth()->user()->role }} {{ auth()->user()->unit ? '· '.auth()->user()->unit : '' }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="logout-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border shadow-sm" id="toggleSidebarBtn" type="button">
                    <i class="bi bi-layout-sidebar-inset fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill d-none d-sm-inline-block">
                    <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                </span>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill text-uppercase">
                    {{ auth()->user()->role }}{{ auth()->user()->unit ? ' - '.auth()->user()->unit : '' }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

@else
    <nav class="navbar navbar-dark shadow-sm" style="background: linear-gradient(135deg,#0d6efd,#0a58ca);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('guest.landing') }}">
                <i class="bi bi-mortarboard-fill"></i> SIAKAD Polindra
            </a>
        </div>
    </nav>
    <div class="container py-4">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        @yield('content')
    </div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@auth
<script>
    (function () {
        const body = document.body;
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('toggleSidebarBtn');

        if (window.innerWidth >= 992 && localStorage.getItem('sidebarCollapsed') === '1') {
            body.classList.add('sidebar-collapsed');
        }

        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth >= 992) {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed') ? '1' : '0');
            } else {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            }
        });

        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });

        document.querySelectorAll('.sidebar-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                }
            });
        });
    })();
</script>
@endauth

</body>
</html>