@extends('layouts.app')

@section('page-title', 'Rekap Kelas Saya')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-journal-text me-2"></i>Rekap Presensi Kelas {{ $namaKelas }}
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <form method="GET" action="{{ route('presensi.rekapKelas') }}" class="row g-2 mb-4">
            <div class="col-6 col-md-3">
                <label class="form-label fw-semibold">Periode</label>
                <select name="periode" class="form-select" id="selectPeriode">
                    <option value="bulan"     {{ $periode == 'bulan'     ? 'selected' : '' }}>Per Bulan</option>
                    <option value="semester1" {{ $periode == 'semester1' ? 'selected' : '' }}>Semester 1</option>
                    <option value="semester2" {{ $periode == 'semester2' ? 'selected' : '' }}>Semester 2</option>
                    <option value="tahunan"   {{ $periode == 'tahunan'   ? 'selected' : '' }}>Per Tahun</option>
                </select>
            </div>
            <div class="col-6 col-md-2" id="colBulan"
                 {{ $periode != 'bulan' ? 'style=display:none' : '' }}>
                <label class="form-label fw-semibold">Bulan</label>
                <select name="bulan" class="form-select">
                    @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $num => $nama)
                        <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label fw-semibold">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>

        {{-- Download buttons --}}
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('presensi.downloadKelas', ['periode' => $periode, 'bulan' => $bulan, 'tahun' => $tahun, 'format' => 'excel']) }}"
               class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Download Excel
            </a>
            <a href="{{ route('presensi.downloadKelas', ['periode' => $periode, 'bulan' => $bulan, 'tahun' => $tahun, 'format' => 'pdf']) }}"
               class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
            </a>
            <span class="text-muted align-self-center" style="font-size:13px;">
                {{ $subtitle }}
            </span>
        </div>

        {{-- Summary --}}
        <div class="row g-2 mb-4">
            @foreach(['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpha' => 'danger'] as $status => $warna)
            <div class="col-6 col-md-3">
                <div class="card bg-{{ $warna }} text-white">
                    <div class="card-body py-3 text-center">
                        <div style="font-size:24px; font-weight:700;">
                            {{ $presensi->where('status', $status)->count() }}
                        </div>
                        <div style="font-size:13px;">{{ $status }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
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
                        <td style="white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}
                        </td>
                        <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $p->jadwal->mata_pelajaran ?? '-' }}</td>
                        <td style="white-space:nowrap;">
                            {{ $p->jadwal->guru->nama_lengkap ?? '-' }}
                        </td>
                        <td>{{ $p->jam_scan ?? '-' }}</td>
                        <td>
                            @php
                                $warna = ['Hadir'=>'success','Izin'=>'info',
                                          'Sakit'=>'warning','Alpha'=>'danger'];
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
</div>
@endsection

@push('scripts')
<script>
document.getElementById('selectPeriode').addEventListener('change', function () {
    document.getElementById('colBulan').style.display =
        this.value === 'bulan' ? 'block' : 'none';
});
</script>
@endpush