@extends('layouts.app')

@section('page-title', 'Detail Kehadiran Siswa')

@section('content')

{{-- Mobile: Info Siswa di atas --}}
<div class="row">

    {{-- Info Siswa --}}
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                @if($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}"
                         width="100" height="100"
                         style="border-radius:50%; object-fit:cover;
                                border:3px solid #1565C0;">
                @else
                    <div style="width:100px;height:100px;border-radius:50%;
                                background:#e0e0e0;display:flex;
                                align-items:center;justify-content:center;
                                margin:0 auto;border:3px solid #1565C0;">
                        <i class="bi bi-person" style="font-size:40px;color:#999;"></i>
                    </div>
                @endif
                <h6 class="mt-3 mb-1 fw-bold">{{ $siswa->nama_lengkap }}</h6>
                <div class="text-muted mb-1" style="font-size:13px;">
                    NISN: {{ $siswa->nisn }}
                </div>
                <span class="badge bg-primary">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>

                {{-- Statistik --}}
                <div class="mt-3">
                    @php $pColor = $persentase >= 75 ? '#2E7D32' : '#C62828'; @endphp
                    <div style="font-size:36px; font-weight:800; color:{{ $pColor }};">
                        {{ $persentase }}%
                    </div>
                    <div style="font-size:12px; color:#888;">Tingkat Kehadiran</div>

                    <div style="height:8px; background:#eee; border-radius:4px;
                                margin:8px 0; overflow:hidden;">
                        <div style="height:8px; width:{{ $persentase }}%;
                                    background:{{ $pColor }}; border-radius:4px;
                                    transition:width 0.5s;"></div>
                    </div>

                    @if($persentase < 75 && $total > 0)
                    <div class="alert" style="background:#FFF3F3; border:1px solid #FFCDD2;
                                              border-radius:8px; padding:8px; margin-top:8px;">
                        <i class="bi bi-exclamation-triangle text-danger me-1"></i>
                        <small class="text-danger">Kehadiran di bawah 75%!</small>
                    </div>
                    @endif
                </div>

                {{-- Summary per status --}}
                <div class="row g-2 mt-2 text-center">
                    <div class="col-6">
                        <div style="background:#E8F5E9; border-radius:8px; padding:8px;">
                            <div style="font-size:20px; font-weight:700; color:#2E7D32;">
                                {{ $hadir }}
                            </div>
                            <div style="font-size:11px; color:#888;">Hadir</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#FFF3E0; border-radius:8px; padding:8px;">
                            <div style="font-size:20px; font-weight:700; color:#E65100;">
                                {{ $sakit }}
                            </div>
                            <div style="font-size:11px; color:#888;">Sakit</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#E3F2FD; border-radius:8px; padding:8px;">
                            <div style="font-size:20px; font-weight:700; color:#1565C0;">
                                {{ $izin }}
                            </div>
                            <div style="font-size:11px; color:#888;">Izin</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#FFF3F3; border-radius:8px; padding:8px;">
                            <div style="font-size:20px; font-weight:700; color:#C62828;">
                                {{ $alpha }}
                            </div>
                            <div style="font-size:11px; color:#888;">Alpha</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('presensi.rekapPerSiswa') }}"
                   class="btn btn-secondary btn-sm mt-3 w-100">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Detail Presensi --}}
    <div class="col-md-9 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        <i class="bi bi-calendar-check me-2"></i>
                        Riwayat — {{ $subtitle }}
                    </span>
                    {{-- Filter --}}
                    <form method="GET"
                          action="{{ route('presensi.detailSiswa', $siswa->id) }}"
                          class="d-flex flex-wrap gap-2">
                        <select name="periode" class="form-select form-select-sm"
                                id="selectPeriode" style="width:120px;">
                            <option value="bulan"     {{ $periode == 'bulan'     ? 'selected' : '' }}>Per Bulan</option>
                            <option value="semester1" {{ $periode == 'semester1' ? 'selected' : '' }}>Semester 1</option>
                            <option value="semester2" {{ $periode == 'semester2' ? 'selected' : '' }}>Semester 2</option>
                            <option value="tahunan"   {{ $periode == 'tahunan'   ? 'selected' : '' }}>Per Tahun</option>
                        </select>
                        <select name="bulan" class="form-select form-select-sm"
                                id="selectBulan" style="width:100px;"
                                {{ $periode != 'bulan' ? 'style=display:none' : '' }}>
                            @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'] as $num => $nama)
                                <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                        <select name="tahun" class="form-select form-select-sm" style="width:85px;">
                            @for($y = now()->year; $y >= now()->year - 3; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($presensi as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td style="white-space:nowrap;">
                                    {{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}
                                </td>
                                <td style="white-space:nowrap;">
                                    {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->dayName }}
                                </td>
                                <td>{{ $p->jadwal->mata_pelajaran ?? '-' }}</td>
                                <td style="white-space:nowrap;">
                                    {{ $p->jadwal->guru->nama_lengkap ?? '-' }}
                                </td>
                                <td>{{ $p->jam_scan ?? '-' }}</td>
                                <td>
                                    @php
                                        $warna = [
                                            'Hadir' => 'success',
                                            'Izin'  => 'info',
                                            'Sakit' => 'warning',
                                            'Alpha' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $warna[$p->status] ?? 'secondary' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $p->keterangan ?? '-' }}
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada data presensi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.getElementById('selectPeriode').addEventListener('change', function () {
    document.getElementById('selectBulan').style.display =
        this.value === 'bulan' ? 'block' : 'none';
});
</script>
@endpush