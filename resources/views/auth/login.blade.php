<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSO — Politeknik Negeri Indramayu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: #e9ecf1;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Ukuran kartu disamakan dengan proporsi UI */
        .sso-card {
            background: #ffffff;
            width: 100%;
            max-width: 760px;
            min-height: 390px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            display: flex;
            overflow: hidden;
        }

        /* Panel Kiri: biru sangat muda khas Polindra */
        .sso-left {
            width: 43%;
            background-color: #f3f8ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            text-align: center;
        }

        .sso-left img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 16px;
        }

        .sso-left .inst-name {
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 15.5px;
            font-weight: 700;
            color: #0b1f3a;
            letter-spacing: 0.8px;
            line-height: 1.35;
            text-transform: uppercase;
        }

        /* Panel Kanan: Form Login */
        .sso-right {
            width: 57%;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 34px 46px;
        }

        .sso-right .sso-title {
            font-size: 28px;
            font-weight: 800;
            color: #0052cc;
            text-align: center;
            line-height: 1;
            margin-bottom: 4px;
        }

        .sso-right .sso-subtitle {
            font-size: 14px;
            font-weight: 800;
            color: #111827;
            text-align: center;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 11px;
        }

        /* Input pertama: putih, border biru */
        .input-username {
            width: 100%;
            height: 40px;
            border: 1.4px solid #0052cc;
            border-radius: 6px;
            background-color: #ffffff;
            padding: 0 12px;
            font-size: 13px;
            color: #374151;
            outline: none;
            transition: box-shadow 0.15s ease;
        }
        .input-username::placeholder {
            color: #8b95a5;
        }
        .input-username:focus {
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        /* Input kedua: background abu-abu */
        .input-password {
            width: 100%;
            height: 40px;
            border: 1px solid #d5dae2;
            border-radius: 6px;
            background-color: #e9ecef;
            padding: 0 12px;
            font-size: 13px;
            color: #374151;
            outline: none;
            transition: box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .input-password::placeholder {
            color: #8b95a5;
        }
        .input-password:focus {
            background-color: #ffffff;
            border-color: #0052cc;
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.14);
        }

        /* Tombol Sign In */
        .btn-sso {
            position: relative;
            width: 100%;
            height: 40px;
            background-color: #0052cc;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 4px;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .btn-sso:hover {
            background-color: #003d99;
        }
        .btn-sso:active {
            transform: scale(0.99);
        }

        /* Ikon gembok di sisi kiri tombol */
        .btn-sso .lock-icon {
            position: absolute;
            left: 14px;
            font-size: 15px;
            color: #ffffff;
        }

        .alert-sso {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        /* Link & info demo di luar kartu */
        .outside-footer {
            margin-top: 14px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            line-height: 1.7;
        }
        .outside-footer a {
            color: #0052cc;
            font-weight: 700;
            text-decoration: none;
        }
        .outside-footer a:hover {
            text-decoration: underline;
        }
        .outside-footer code {
            background: #dde3ec;
            color: #1e293b;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 11px;
        }

        @media (max-width: 680px) {
            .sso-card {
                flex-direction: column;
                max-width: 380px;
                min-height: auto;
            }
            .sso-left {
                width: 100%;
                padding: 22px 16px;
            }
            .sso-left img {
                width: 80px;
                height: 80px;
                margin-bottom: 10px;
            }
            .sso-left .inst-name {
                font-size: 14px;
            }
            .sso-right {
                width: 100%;
                padding: 24px 24px 30px;
            }
            .sso-right .sso-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <div class="sso-card">
        {{-- Panel Kiri --}}
        <div class="sso-left">
            <img src="{{ asset('img/logo-polindra.png') }}" alt="Logo Polindra">
            <div class="inst-name">
                POLITEKNIK NEGERI<br>INDRAMAYU
            </div>
        </div>

        {{-- Panel Kanan --}}
        <div class="sso-right">
            <div class="sso-title">SSO</div>
            <div class="sso-subtitle">Single Sign On</div>

            @if(session('error'))
                <div class="alert-sso">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-sso">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="text" name="login" value="{{ old('login') }}"
                           class="input-username"
                           placeholder="Username or email"
                           required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password"
                           class="input-password"
                           placeholder="Password"
                           required>
                </div>
                <button type="submit" class="btn-sso">
                    <i class="bi bi-lock-fill lock-icon"></i>
                    Sign In
                </button>
            </form>
        </div>
    </div>

    <div class="outside-footer">
        Belum punya akun mahasiswa? <a href="{{ route('register') }}">Daftar di sini</a>
        <br>
        <span>Demo: <code>mhs_meidi</code> / <code>dosen_ali</code> / <code>adm_akademik</code> / <code>upa_tik</code> | Password: <code>password123</code></span>
    </div>

</body>
</html>