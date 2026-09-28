@extends('layouts.app')

@section('page-title', 'Rekap Presensi')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-clipboard-data me-2"></i>Rekap Presensi
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <form method="GET" action="{{ route('presensi.rekap') }}" class="row g-2 mb-4">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ $tanggal }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}"
                            {{ $kelasId == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
        </form>

        {{-- Summary --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body py-3 text-center">
                        <div style="font-size:28px; font-weight:700;">
                            {{ $presensi->where('status', 'Hadir')->count() }}
                        </div>
                        <div style="font-size:13px;">Hadir</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body py-3 text-center">
                        <div style="font-size:28px; font-weight:700;">
                            {{ $presensi->where('status', 'Izin')->count() }}
                        </div>
                        <div style="font-size:13px;">Izin</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body py-3 text-center">
                        <div style="font-size:28px; font-weight:700;">
                            {{ $presensi->where('status', 'Sakit')->count() }}
                        </div>
                        <div style="font-size:13px;">Sakit</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body py-3 text-center">
                        <div style="font-size:28px; font-weight:700;">
                            {{ $presensi->where('status', 'Alpha')->count() }}
                        </div>
                        <div style="font-size:13px;">Alpha</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Jam Scan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presensi as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($p->siswa->foto)
                                <img src="{{ asset('storage/' . $p->siswa->foto) }}"
                                     width="35" height="35"
                                     style="border-radius:50%; object-fit:cover;">
                            @else
                                <div style="width:35px;height:35px;border-radius:50%;
                                            background:#e0e0e0;display:flex;
                                            align-items:center;justify-content:center;">
                                    <i class="bi bi-person" style="color:#999;"></i>
                                </div>
                            @endif
                            {{ $p->siswa->nama_lengkap ?? '-' }}
                        </div>
                    </td>
                    <td>{{ $p->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $p->jadwal->mata_pelajaran ?? '-' }}</td>
                    <td>{{ $p->jadwal->guru->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->jam_scan ?? '-' }}</td>
                    <td>
                        @php
                            $warna = [
                                'Hadir' => 'success', 'Izin'  => 'info',
                                'Sakit' => 'warning', 'Alpha' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $warna[$p->status] ?? 'secondary' }}">
                            {{ $p->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada data presensi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection