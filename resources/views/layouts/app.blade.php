<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Presensi SMPN 2 Kertek')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            background: #EFF3FB;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            height: 100vh;
            height: 100dvh;
            background: linear-gradient(180deg, #1565C0 0%, #0D47A1 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(13, 71, 161, 0.2);
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-header .logo-circle {
            width: 60px; height: 60px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            border: 2px solid rgba(255,255,255,0.25);
        }

        .sidebar-header h6 {
            color: white;
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 3px;
        }

        .sidebar-header small {
            color: rgba(255,255,255,0.65);
            font-size: 11px;
        }

        .sidebar-user {
            margin: 12px 16px;
            padding: 10px 14px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .sidebar-user .user-avatar {
            width: 34px; height: 34px;
            background: #FFB300;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user .user-info .name {
            color: white;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
        }

        .sidebar-user .user-info .role {
            color: rgba(255,255,255,0.65);
            font-size: 11px;
        }

        .sidebar nav {
            flex: 1;
            padding: 8px 0;
        }

        .menu-label {
            color: rgba(255,255,255,0.4);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 14px 20px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.75);
            padding: 10px 16px;
            margin: 2px 10px;
            border-radius: 10px;
            font-size: 13.5px;
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: white;
            font-weight: 600;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 10px;
            width: 3px;
            height: 20px;
            background: #FFB300;
            border-radius: 2px;
        }

        .nav-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.12);
            flex-shrink: 0;
            position: sticky;
            bottom: 0;
            background: #0D47A1;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,59,48,0.2);
            border-color: rgba(255,59,48,0.3);
            color: #ff6b6b;
        }

        /* ===== OVERLAY (mobile) ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white;
            padding: 14px 24px;
            border-bottom: 1px solid #E3EAF6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
            box-shadow: 0 2px 8px rgba(21,101,192,0.06);
            flex-shrink: 0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-hamburger {
            display: none;
            background: none;
            border: none;
            padding: 6px;
            border-radius: 8px;
            color: #1565C0;
            font-size: 20px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-hamburger:hover {
            background: #EFF3FB;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: #1565C0;
            margin: 0;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #EFF3FB;
            border-radius: 20px;
        }

        .topbar-user .avatar {
            width: 28px; height: 28px;
            background: #1565C0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .topbar-user .name {
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }

        /* ===== CONTENT AREA ===== */
        .content-area {
            padding: 24px;
            flex: 1;
        }

        /* ===== CARD ===== */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(21,101,192,0.07);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #E3EAF6;
            border-radius: 14px 14px 0 0 !important;
            padding: 16px 20px;
            font-weight: 600;
            color: #1a1a2e;
        }

        /* ===== ALERT ===== */
        .alert-success {
            background: #E8F5E9;
            border: 1px solid #C8E6C9;
            border-radius: 10px;
            color: #2E7D32;
        }

        .alert-danger {
            background: #FFF3F3;
            border: 1px solid #FFCDD2;
            border-radius: 10px;
            color: #C62828;
        }

        .alert-warning {
            background: #FFFDE7;
            border: 1px solid #FFF176;
            border-radius: 10px;
            color: #F57F17;
        }

        /* ===== TABLE ===== */
        .table thead th {
            font-size: 13px;
            color: #555;
            font-weight: 600;
            border-bottom: 2px solid #E3EAF6;
        }

        /* Tabel scrollable di mobile */
        .table-responsive {
            border-radius: 0 0 14px 14px;
        }

        /* ===== BUTTON ===== */
        .btn-primary {
            background: #1565C0;
            border-color: #1565C0;
        }
        .btn-primary:hover {
            background: #0D47A1;
            border-color: #0D47A1;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(21,101,192,0.2); border-radius: 3px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-270px);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .btn-hamburger {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .topbar {
                padding: 12px 16px;
            }

            .content-area {
                padding: 16px;
            }

            .topbar-user .name {
                display: none;
            }

            /* Card header wrap di mobile */
            .card-header {
                flex-wrap: wrap;
                gap: 8px;
            }

            /* Form filter stack di mobile */
            .row.g-2 .col-auto {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .topbar-title {
                font-size: 14px;
            }

            .content-area {
                padding: 12px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Overlay untuk mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- SIDEBAR --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-circle">
            <i class="bi bi-mortarboard-fill" style="font-size:28px; color:white;"></i>
        </div>
        <h6>SMPN 2 Kertek</h6>
        <small>Sistem Presensi Digital</small>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">
            <i class="bi bi-person-fill" style="font-size:16px; color:white;"></i>
        </div>
        <div class="user-info">
            <div class="name">{{ auth()->user()->name }}</div>
            <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </div>

    <nav>
        <div class="menu-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        @if(auth()->user()->isAdmin())
        <div class="menu-label">Data Master</div>
        <a href="{{ route('kelas.index') }}"
           class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Data Kelas
        </a>
        <a href="{{ route('siswa.index') }}"
           class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Data Siswa
        </a>
        <a href="{{ route('guru.index') }}"
           class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Data Guru
        </a>
        <a href="{{ route('jadwal.index') }}"
           class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Jadwal Pelajaran
        </a>
        <a href="{{ route('user.index') }}"
           class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Manajemen Akun
        </a>

        <div class="menu-label">Presensi</div>
        <a href="{{ route('presensi.rekap') }}"
           class="nav-link {{ request()->routeIs('presensi.rekap') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Rekap Presensi
        </a>
        @endif

        @php
            $punyaJadwal = auth()->user()->guru_id
                ? \App\Models\JadwalPelajaran::where('guru_id', auth()->user()->guru_id)->exists()
                : false;
        @endphp

        @if(auth()->user()->isGuru())
        <div class="menu-label">Presensi</div>
@if($punyaJadwal)
<a href="{{ route('presensi.faceId') }}"
   class="nav-link {{ request()->routeIs('presensi.faceId') ? 'active' : '' }}">
    <i class="bi bi-person-bounding-box"></i> Face ID Presensi
</a>
<a href="{{ route('presensi.rekapGuru') }}"
   class="nav-link {{ request()->routeIs('presensi.rekapGuru') ? 'active' : '' }}">
    <i class="bi bi-clipboard-data"></i> Rekap Mapel Saya
</a>
<a href="{{ route('presensi.riwayatSiswa') }}"
   class="nav-link {{ request()->routeIs('presensi.riwayatSiswa') ? 'active' : '' }}">
    <i class="bi bi-person-lines-fill"></i> Riwayat Per Siswa
</a>
<a href="{{ route('jadwal.saya') }}"
   class="nav-link {{ request()->routeIs('jadwal.saya') ? 'active' : '' }}">
    <i class="bi bi-calendar-week"></i> Jadwal Mengajar
</a>
        @else
        <div style="padding:10px 16px; margin:2px 10px;
                    background:rgba(255,255,255,0.05); border-radius:10px;">
            <small style="color:rgba(255,255,255,0.5); font-size:12px;">
                <i class="bi bi-info-circle me-1"></i>
                Belum ada jadwal mengajar
            </small>
        </div>
        @endif
        @endif

        @if(auth()->user()->isWalikelas())
        <div class="menu-label">Walikelas</div>
        <a href="{{ route('presensi.rekapKelas') }}"
           class="nav-link {{ request()->routeIs('presensi.rekapKelas') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Rekap Kelas Saya
        </a>
        <a href="{{ route('presensi.rekapPerSiswa') }}"
           class="nav-link {{ request()->routeIs('presensi.rekapPerSiswa') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> Rekap Per Siswa
        </a>
        @endif

        @if(auth()->user()->isGuru() || auth()->user()->isWalikelas())
        <div class="menu-label">Akun</div>
        <a href="{{ route('profile.index') }}"
           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profile Saya
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i>
                Keluar dari Sistem
            </button>
        </form>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="main-content" id="mainContent">
    <div class="topbar">
        <div class="topbar-left">
            <button class="btn-hamburger" id="btnHamburger">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="topbar-title">
                <i class="bi bi-chevron-right me-1" style="font-size:12px;"></i>
                @yield('page-title', 'Dashboard')
            </h6>
        </div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="avatar">
                    <i class="bi bi-person-fill" style="font-size:13px; color:white;"></i>
                </div>
                <span class="name">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar        = document.getElementById('sidebar');
const overlay        = document.getElementById('sidebarOverlay');
const btnHamburger   = document.getElementById('btnHamburger');

// Toggle sidebar
btnHamburger.addEventListener('click', function () {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
});

// Tutup sidebar saat klik overlay
overlay.addEventListener('click', function () {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
});

// Tutup sidebar saat klik menu (mobile)
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
    });
});
</script>
@stack('scripts')
</body>
</html>