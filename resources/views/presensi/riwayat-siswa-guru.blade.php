@extends('layouts.app')

@section('page-title', 'Riwayat Per Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-person-lines-fill me-2"></i>
        Riwayat Kehadiran Per Siswa — Mapel Saya
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <form method="GET" action="{{ route('presensi.riwayatSiswa') }}"
              class="row g-2 mb-4">
            <div class="col-6 col-md-2">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}"
                            {{ $kelasId == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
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
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>

        <p class="text-muted mb-3" style="font-size:13px;">
            <i class="bi bi-calendar me-1"></i> {{ $subtitle }}
            — <span class="text-danger fw-semibold">Merah = kehadiran di bawah 75%</span>
        </p>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th width="50">Foto</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th class="text-center">H</th>
                        <th class="text-center">I</th>
                        <th class="text-center">S</th>
                        <th class="text-center">A</th>
                        <th class="text-center">% Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapSiswa as $i => $r)
                    <tr class="{{ $r['persentase'] < 75 && $r['total'] > 0 ? 'table-danger' : '' }}">
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if($r['siswa']->foto)
                                <img src="{{ asset('storage/' . $r['siswa']->foto) }}"
                                     width="35" height="35"
                                     style="border-radius:50%; object-fit:cover;">
                            @else
                                <div style="width:35px;height:35px;border-radius:50%;
                                            background:#e0e0e0;display:flex;
                                            align-items:center;justify-content:center;">
                                    <i class="bi bi-person" style="color:#999;"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="white-space:nowrap;">
                                {{ $r['siswa']->nama_lengkap }}
                            </div>
                            @if($r['persentase'] < 75 && $r['total'] > 0)
                                <span class="badge bg-danger" style="font-size:10px;">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Rendah
                                </span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">
                            {{ $r['siswa']->kelas->nama_kelas ?? '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success">{{ $r['hadir'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">{{ $r['izin'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark">{{ $r['sakit'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">{{ $r['alpha'] }}</span>
                        </td>
                        <td class="text-center">
                            @php $pColor = $r['persentase'] >= 75 ? '#2E7D32' : '#C62828'; @endphp
                            <div style="font-weight:700; color:{{ $pColor }}; font-size:14px;">
                                {{ $r['persentase'] }}%
                            </div>
                            <div style="height:4px; background:#eee; border-radius:2px;
                                        margin-top:3px; min-width:50px;">
                                <div style="height:4px; width:{{ $r['persentase'] }}%;
                                            background:{{ $pColor }}; border-radius:2px;"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data presensi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-2" style="font-size:12px; color:#888;">
            <span class="me-3"><span class="badge bg-success">H</span> Hadir</span>
            <span class="me-3"><span class="badge bg-info text-dark">I</span> Izin</span>
            <span class="me-3"><span class="badge bg-warning text-dark">S</span> Sakit</span>
            <span><span class="badge bg-danger">A</span> Alpha</span>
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