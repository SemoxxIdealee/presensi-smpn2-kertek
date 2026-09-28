@extends('layouts.app')

@section('page-title', 'Jadwal Mengajar Saya')

@section('content')
<div class="row">

    {{-- Info Guru --}}
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                @if($guru->foto)
                    <img src="{{ asset('storage/' . $guru->foto) }}"
                         width="100" height="100"
                         style="border-radius:50%; object-fit:cover;
                                border:3px solid #1565C0;">
                @else
                    <div style="width:100px; height:100px; border-radius:50%;
                                background:#e0e0e0; display:flex;
                                align-items:center; justify-content:center;
                                margin:0 auto; border:3px solid #1565C0;">
                        <i class="bi bi-person" style="font-size:40px; color:#999;"></i>
                    </div>
                @endif
                <h6 class="mt-3 mb-1 fw-bold">{{ $guru->nama_lengkap }}</h6>
                <span class="badge bg-primary mb-2">{{ $guru->mata_pelajaran }}</span>

                <div class="mt-3">
                    <div class="p-2 bg-light rounded mb-2">
                        <div style="font-size:22px; font-weight:700; color:#1565C0;">
                            {{ $totalJam }}<small style="font-size:13px;">j</small>
                            @if($sisaMenit > 0)
                                {{ $sisaMenit }}<small style="font-size:13px;">m</small>
                            @endif
                        </div>
                        <div style="font-size:12px; color:#888;">Total / minggu</div>
                    </div>
                    <div class="p-2 bg-light rounded">
                        <div style="font-size:22px; font-weight:700; color:#2E7D32;">
                            {{ $jadwal->count() }}
                        </div>
                        <div style="font-size:12px; color:#888;">Sesi / minggu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Jadwal per Hari --}}
    <div class="col-md-9 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-week me-2"></i>Jadwal Mengajar Mingguan
            </div>
            <div class="card-body">
                @if($jadwal->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                        <p class="mt-2">Belum ada jadwal mengajar</p>
                    </div>
                @else
                    @php
                        $hariUrutan    = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                        $jadwalPerHari = $jadwal->groupBy('hari');
                        $warnaHari     = [
                            'Senin'  => 'primary', 'Selasa' => 'success',
                            'Rabu'   => 'warning', 'Kamis'  => 'info',
                            'Jumat'  => 'danger',  'Sabtu'  => 'secondary'
                        ];
                        $hariMap = [
                            'Sunday'    => 'Minggu', 'Monday'    => 'Senin',
                            'Tuesday'   => 'Selasa', 'Wednesday' => 'Rabu',
                            'Thursday'  => 'Kamis',  'Friday'    => 'Jumat',
                            'Saturday'  => 'Sabtu',
                        ];
                        $hariIni = $hariMap[\Carbon\Carbon::now()->englishDayOfWeek] ?? '';
                    @endphp

                    @foreach($hariUrutan as $hari)
                        @if(isset($jadwalPerHari[$hari]))
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                <span class="badge bg-{{ $warnaHari[$hari] }}"
                                      style="font-size:13px; padding:6px 12px;">
                                    {{ $hari }}
                                </span>
                                @if($hari === $hariIni)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i>Hari Ini
                                    </span>
                                @endif
                                <small class="text-muted">
                                    {{ $jadwalPerHari[$hari]->count() }} sesi
                                </small>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Kelas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Durasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jadwalPerHari[$hari] as $j)
                                        @php
                                            $menit = \Carbon\Carbon::parse($j->jam_mulai)
                                                        ->diffInMinutes(\Carbon\Carbon::parse($j->jam_selesai));
                                            $jam   = floor($menit / 60);
                                            $sisa  = $menit % 60;
                                            $sekarang    = \Carbon\Carbon::now()->format('H:i:s');
                                            $berlangsung = $hari === $hariIni
                                                && $sekarang >= $j->jam_mulai
                                                && $sekarang <= $j->jam_selesai;
                                        @endphp
                                        <tr class="{{ $berlangsung ? 'table-success' : '' }}">
                                            <td style="white-space:nowrap;">
                                                {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                                @if($berlangsung)
                                                    <span class="badge bg-success ms-1"
                                                          style="font-size:10px;">
                                                        Berlangsung
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ $j->kelas->nama_kelas ?? '-' }}
                                                </span>
                                            </td>
                                            <td>{{ $j->mata_pelajaran }}</td>
                                            <td style="white-space:nowrap;">
                                                <small class="text-muted">
                                                    {{ $jam > 0 ? $jam.'j ' : '' }}{{ $sisa > 0 ? $sisa.'m' : '' }}
                                                </small>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>

</div>
@endsection