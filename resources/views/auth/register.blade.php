<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIAKAD Polindra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #eceef2;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .reg-card {
            background: #fff;
            width: 100%;
            max-width: 1020px;
            border-radius: 26px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.08);
            display: flex;
            overflow: hidden;
        }

        /* Panel Kiri */
        .reg-left {
            width: 36%;
            background-color: #f2f7ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 28px;
            text-align: center;
        }
        .reg-left img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 18px;
        }
        .reg-left .inst-name {
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 19px;
            font-weight: 700;
            color: #0b1f3a;
            letter-spacing: 1.1px;
            line-height: 1.25;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .feature-list {
            text-align: left;
            font-size: 12.5px;
            color: #334155;
            width: 100%;
            max-width: 240px;
        }
        .feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .feature-list i {
            color: #0052cc;
            font-size: 15px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        /* Panel Kanan */
        .reg-right {
            width: 64%;
            padding: 36px 48px;
            background: #fff;
        }
        .reg-title {
            font-size: 24px;
            font-weight: 800;
            color: #0052cc;
            margin-bottom: 4px;
        }
        .reg-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 22px;
        }

        .field-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            display: block;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i.field-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 15px;
            pointer-events: none;
        }
        .input-soft {
            width: 100%;
            height: 43px;
            border: 1.5px solid #dbe2ea;
            border-radius: 10px;
            background: #f8fafc;
            padding: 0 14px 0 38px;
            font-size: 13.5px;
            color: #1e293b;
            outline: none;
            transition: all 0.15s ease;
        }
        .input-soft:focus {
            background: #fff;
            border-color: #0052cc;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.12);
        }
        .input-soft.is-invalid {
            border-color: #dc2626;
            background: #fef2f2;
        }

        /* Password toggle */
        .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            font-size: 15px;
            padding: 2px;
        }
        .toggle-pw:hover { color: #0052cc; }

        /* Strength bar */
        .strength-bar {
            height: 5px;
            border-radius: 99px;
            background: #e2e8f0;
            margin-top: 6px;
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 99px;
            transition: width 0.25s ease, background-color 0.25s ease;
        }
        .strength-text {
            font-size: 11px;
            margin-top: 3px;
            color: #64748b;
        }

        .btn-submit {
            width: 100%;
            height: 45px;
            background: #0052cc;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            border: none;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .btn-submit:hover { background: #003d99; }
        .btn-submit:active { transform: scale(0.99); }
        .btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }

        .error-msg {
            font-size: 11.5px;
            color: #dc2626;
            margin-top: 4px;
            display: block;
        }
        .alert-sso {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .login-link {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #64748b;
        }
        .login-link a {
            color: #0052cc;
            font-weight: 700;
            text-decoration: none;
        }
        .login-link a:hover { text-decoration: underline; }

        @media (max-width: 850px) {
            .reg-card { flex-direction: column; max-width: 480px; }
            .reg-left { width: 100%; padding: 28px 20px; }
            .feature-list { display: none; }
            .reg-right { width: 100%; padding: 28px 24px 36px; }
        }
    </style>
</head>
<body>

<div class="reg-card">
    {{-- Panel Kiri --}}
    <div class="reg-left">
        <img src="{{ asset('img/logo-polindra.png') }}" alt="Logo Polindra">
        <div class="inst-name">
            POLITEKNIK NEGERI<br>INDRAMAYU
        </div>
        <ul class="feature-list list-unstyled mb-0">
            <li><i class="bi bi-check-circle-fill"></i> <span>Satu akun untuk SIAKAD &amp; E-Learning</span></li>
            <li><i class="bi bi-shield-lock-fill"></i> <span>Password terenkripsi (Bcrypt) &amp; sesi aman</span></li>
            <li><i class="bi bi-journal-check"></i> <span>Akses KRS, KHS, Materi, Tugas &amp; Kuis</span></li>
            <li><i class="bi bi-clock-history"></i> <span>Audit trail mencatat aktivitas secara otomatis</span></li>
        </ul>
    </div>

    {{-- Panel Kanan: Form Register --}}
    <div class="reg-right">
        <div class="reg-title"><i class="bi bi-person-plus-fill me-2"></i>Daftar Akun Mahasiswa</div>
        <div class="reg-subtitle">Lengkapi data di bawah ini untuk membuat akun SIAKAD &amp; E-Learning.</div>

        @if(session('error'))
            <div class="alert-sso">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-sso">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="field-label">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="bi bi-person-fill field-icon"></i>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="input-soft @error('name') is-invalid @enderror"
                               placeholder="Nama sesuai ijazah" required>
                    </div>
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6">
                    <label class="field-label">NIM (Username Login)</label>
                    <div class="input-wrap">
                        <i class="bi bi-person-badge-fill field-icon"></i>
                        <input type="text" name="nim" value="{{ old('nim') }}"
                               class="input-soft @error('nim') is-invalid @enderror"
                               placeholder="Contoh: 2507039" required>
                    </div>
                    @error('nim') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6">
                    <label class="field-label">Email</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope-fill field-icon"></i>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="input-soft @error('email') is-invalid @enderror"
                               placeholder="nama@student.polindra.ac.id" required>
                    </div>
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6">
                    <label class="field-label">Kelas</label>
                    <div class="input-wrap">
                        <i class="bi bi-people-fill field-icon"></i>
                        <input type="text" name="kelas" value="{{ old('kelas', 'SIKC 2B') }}"
                               class="input-soft @error('kelas') is-invalid @enderror"
                               placeholder="Contoh: SIKC 2B" required>
                    </div>
                    @error('kelas') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                {{-- Dropdown Jurusan (Interaktif) --}}
                <div class="col-md-6">
                    <label class="field-label">Jurusan</label>
                    <div class="input-wrap">
                        <i class="bi bi-diagram-3-fill field-icon"></i>
                        <select id="jurusanSelect" class="input-soft" style="padding-left: 38px;">
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Teknik">Jurusan Teknik</option>
                            <option value="Teknik Informatika">Jurusan Teknik Informatika</option>
                            <option value="Kesehatan">Jurusan Kesehatan</option>
                        </select>
                    </div>
                </div>

                {{-- Dropdown Program Studi (Dinamis mengikuti Jurusan) --}}
                <div class="col-md-6">
                    <label class="field-label">Program Studi</label>
                    <div class="input-wrap">
                        <i class="bi bi-mortarboard-fill field-icon"></i>
                        <select name="prodi" id="prodiSelect"
                                class="input-soft @error('prodi') is-invalid @enderror"
                                style="padding-left: 38px;" required>
                            <option value="">-- Pilih Jurusan Terlebih Dahulu --</option>
                        </select>
                    </div>
                    @error('prodi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                {{-- Password dengan indikator kekuatan --}}
                <div class="col-md-6">
                    <label class="field-label">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill field-icon"></i>
                        <input type="password" name="password" id="passwordInput"
                               class="input-soft @error('password') is-invalid @enderror"
                               style="padding-right: 38px;"
                               placeholder="Minimal 6 karakter" required>
                        <button type="button" class="toggle-pw" id="togglePw1" aria-label="Lihat password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <div class="strength-text" id="strengthText">Kekuatan password: -</div>
                    @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="col-md-6">
                    <label class="field-label">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-lock-fill field-icon"></i>
                        <input type="password" name="password_confirmation" id="passwordConfirm"
                               class="input-soft" style="padding-right: 38px;"
                               placeholder="Ulangi password" required>
                        <button type="button" class="toggle-pw" id="togglePw2" aria-label="Lihat konfirmasi password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="strength-text" id="matchText"></div>
                </div>
            </div>

            <button type="submit" class="btn-submit mt-4" id="submitBtn">
                <i class="bi bi-check2-circle"></i>
                <span id="submitText">Daftar &amp; Masuk</span>
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</div>

<script>
    // Data Prodi Resmi Polindra per Jurusan
    const prodiMap = {
        'Teknik': [
            'D3 Teknik Pendingin dan Tata Udara',
            'D3 Teknik Mesin',
            'S1 Terapan Instrumentasi dan Kontrol',
            'S1 Terapan Teknologi Material',
            'S1 Terapan Perancangan Manufaktur'
        ],
        'Teknik Informatika': [
            'D3 Teknik Informatika',
            'S1 Terapan Teknologi Rekayasa Komputer',
            'S1 Terapan Sistem Informasi Kota Cerdas',
            'S1 Terapan Rekayasa Perangkat Lunak'
        ],
        'Kesehatan': [
            'D3 Keperawatan',
            'S1 Terapan Teknologi Laboratorium Medis',
            'S1 Terapan Teknologi Rekayasa Elektro-Medis'
        ]
    };

    const jurusanSelect = document.getElementById('jurusanSelect');
    const prodiSelect = document.getElementById('prodiSelect');
    const oldProdi = @json(old('prodi', ''));

    function populateProdi(jurusan, selected = '') {
        prodiSelect.innerHTML = '<option value="">-- Pilih Program Studi --</option>';
        if (!jurusan || !prodiMap[jurusan]) {
            prodiSelect.innerHTML = '<option value="">-- Pilih Jurusan Terlebih Dahulu --</option>';
            return;
        }
        prodiMap[jurusan].forEach(function (nama) {
            const opt = document.createElement('option');
            opt.value = nama;
            opt.textContent = nama;
            if (nama === selected) opt.selected = true;
            prodiSelect.appendChild(opt);
        });
    }

    // Jika ada old('prodi'), cari jurusannya dan set otomatis
    if (oldProdi) {
        for (const [jur, list] of Object.entries(prodiMap)) {
            if (list.includes(oldProdi)) {
                jurusanSelect.value = jur;
                populateProdi(jur, oldProdi);
                break;
            }
        }
    }

    jurusanSelect.addEventListener('change', function () {
        populateProdi(this.value);
    });

    // Toggle show/hide password
    function bindToggle(btnId, inputId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        btn.addEventListener('click', function () {
            const isPw = input.type === 'password';
            input.type = isPw ? 'text' : 'password';
            btn.innerHTML = isPw ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    }
    bindToggle('togglePw1', 'passwordInput');
    bindToggle('togglePw2', 'passwordConfirm');

    // Indikator kekuatan password
    const passwordInput = document.getElementById('passwordInput');
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');

    passwordInput.addEventListener('input', function () {
        const val = this.value;
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        let width = 0, color = '#e2e8f0', label = 'Kekuatan password: -';
        if (val.length === 0) {
            width = 0;
        } else if (score <= 1) {
            width = 25; color = '#dc2626'; label = 'Lemah';
        } else if (score <= 2) {
            width = 50; color = '#f59e0b'; label = 'Sedang';
        } else if (score <= 3) {
            width = 75; color = '#2563eb'; label = 'Kuat';
        } else {
            width = 100; color = '#16a34a'; label = 'Sangat Kuat';
        }
        strengthFill.style.width = width + '%';
        strengthFill.style.backgroundColor = color;
        strengthText.textContent = 'Kekuatan password: ' + label;
    });

    // Cek kecocokan konfirmasi password
    const passwordConfirm = document.getElementById('passwordConfirm');
    const matchText = document.getElementById('matchText');
    passwordConfirm.addEventListener('input', function () {
        if (this.value === '') {
            matchText.textContent = '';
        } else if (this.value === passwordInput.value) {
            matchText.textContent = 'Password cocok ✓';
            matchText.style.color = '#16a34a';
        } else {
            matchText.textContent = 'Password belum cocok';
            matchText.style.color = '#dc2626';
        }
    });

    // Loading state saat submit
    const form = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    form.addEventListener('submit', function () {
        if (!prodiSelect.value) {
            alert('Silakan pilih Jurusan dan Program Studi terlebih dahulu.');
            return;
        }
        submitBtn.disabled = true;
        submitText.textContent = 'Memproses pendaftaran...';
    });
</script>

</body>
</html>