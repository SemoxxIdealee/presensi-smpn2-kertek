@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- KARTU STATISTIK --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #1a5276, #2e86c1);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $totalSiswa }}</div>
                    <div class="small opacity-75">Total Siswa</div>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #1e8449, #27ae60);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $totalGuru }}</div>
                    <div class="small opacity-75">Total Guru</div>
                </div>
                <i class="bi bi-person-badge fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #7d6608, #d4ac0d);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $totalKelas }}</div>
                    <div class="small opacity-75">Total Kelas</div>
                </div>
                <i class="bi bi-door-open fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #6c3483, #9b59b6);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-4 fw-bold">{{ $totalHadir }}</div>
                    <div class="small opacity-75">Hadir Hari Ini</div>
                </div>
                <i class="bi bi-clipboard-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- INFO SEKOLAH --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-info-circle"></i> Informasi Sistem
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted">Nama Sekolah</td>
                        <td class="fw-bold">SMPN 2 Kertek</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sistem</td>
                        <td class="fw-bold">Presensi Face ID</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td class="fw-bold">{{ now()->translatedFormat('l, d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Login sebagai</td>
                        <td class="fw-bold">{{ ucfirst(auth()->user()->role) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <i class="bi bi-clock-history"></i> Presensi Hari Ini
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div class="text-center">
                    <div class="display-4 fw-bold text-success">{{ $totalHadir }}</div>
                    <div class="text-muted">Siswa hadir dari {{ $totalSiswa }} total siswa</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection