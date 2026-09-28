<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Presensi SMPN 2 Kertek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #EFF3FB;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            display: flex;
            width: 900px;
            min-height: 540px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(21, 101, 192, 0.15);
        }

        /* Panel Kiri */
        .login-left {
            flex: 1;
            background: linear-gradient(145deg, #1565C0, #0288D1);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -80px; right: -80px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -50px; left: -50px;
        }

        .login-left .logo-icon {
            width: 90px; height: 90px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 3px solid rgba(255,255,255,0.3);
        }

        .login-left h2 {
            color: white;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-left p {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .login-left .fitur-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 10px 16px;
            margin-bottom: 10px;
            text-align: left;
            width: 100%;
        }

        .login-left .fitur-item i {
            font-size: 18px;
            color: #FFB300;
            flex-shrink: 0;
        }

        .login-left .fitur-item span {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
        }

        /* Panel Kanan */
        .login-right {
            width: 380px;
            background: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h4 {
            font-size: 22px;
            font-weight: 700;
            color: #1565C0;
            margin-bottom: 6px;
        }

        .login-right p.subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e0e0e0;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 10px 0 0 10px;
        }

        .input-group .btn-toggle {
            border: 1.5px solid #e0e0e0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: white;
            color: #888;
            padding: 0 14px;
        }

        .input-group .btn-toggle:hover {
            background: #f5f5f5;
        }

        .btn-login {
            background: linear-gradient(135deg, #1565C0, #0288D1);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.2s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0D47A1, #0277BD);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(21, 101, 192, 0.3);
        }

        .alert-error {
            background: #FFF3F3;
            border: 1px solid #FFCDD2;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #C62828;
            margin-bottom: 20px;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .login-wrapper { flex-direction: column; width: 95%; }
            .login-left { padding: 30px 20px; }
            .login-right { width: 100%; padding: 30px 25px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Panel Kiri --}}
    <div class="login-left">
        <div class="logo-icon">
            <i class="bi bi-mortarboard-fill" style="font-size:40px; color:white;"></i>
        </div>
        <h2>SMPN 2 Kertek</h2>
        <p>Sistem Presensi Digital<br>Berbasis QR Code</p>

        <div class="fitur-item">
            <i class="bi bi-qr-code-scan"></i>
            <span>Presensi cepat dengan scan QR Code</span>
        </div>
        <div class="fitur-item">
            <i class="bi bi-graph-up"></i>
            <span>Rekap kehadiran real-time</span>
        </div>
        <div class="fitur-item">
            <i class="bi bi-file-earmark-excel"></i>
            <span>Download laporan Excel & PDF</span>
        </div>
        <div class="fitur-item">
            <i class="bi bi-shield-check"></i>
            <span>Akses sesuai role pengguna</span>
        </div>
    </div>

    {{-- Panel Kanan --}}
    <div class="login-right">
        <h4>Selamat Datang!</h4>
        <p class="subtitle">Masuk untuk mengakses sistem presensi</p>

        {{-- Error --}}
        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle me-2"></i>
            Email atau password salah. Silakan coba lagi.
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email anda"
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="inputPassword"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password anda">
                    <button type="button" class="btn-toggle" id="togglePassword">
                        <i class="bi bi-eye" id="iconToggle"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 d-flex align-items-center">
                <input type="checkbox" name="remember" id="remember"
                       class="form-check-input me-2" style="border-radius:4px;">
                <label for="remember" style="font-size:13px; color:#666;">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        <div class="footer-text">
            © {{ date('Y') }} SMPN 2 Kertek — Sistem Presensi Digital
        </div>
    </div>

</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('inputPassword');
    const icon  = document.getElementById('iconToggle');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>

</body>
</html>