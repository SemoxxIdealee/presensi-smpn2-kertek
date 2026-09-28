@extends('layouts.app')

@section('page-title', 'Detail Guru')

@section('content')
<div class="row">

    {{-- Kolom Kiri: Info Guru --}}
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                @if($guru->foto)
                    <img src="{{ asset('storage/' . $guru->foto) }}"
                         width="120" height="120"
                         style="border-radius:50%; object-fit:cover;
                                border:4px solid #1a5276;">
                @else
                    <div style="width:120px; height:120px; border-radius:50%;
                                background:#e0e0e0; display:flex;
                                align-items:center; justify-content:center;
                                margin:0 auto; border:4px solid #1a5276;">
                        <i class="bi bi-person" style="font-size:50px; color:#999;"></i>
                    </div>
                @endif

                <h5 class="mt-3 mb-1 fw-bold">{{ $guru->nama_lengkap }}</h5>
                <span class="badge bg-primary mb-3">{{ $guru->mata_pelajaran }}</span>

                <table class="table table-sm table-borderless text-start">
                    <tr>
                        <td class="text-muted" width="40%">NIP</td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. HP</td>
                        <td>{{ $guru->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Jam</td>
                        <td>
                            <span class="badge bg-success">
                                {{ $totalJam }} jam {{ $sisaMenit > 0 ? $sisaMenit . ' menit' : '' }} / minggu
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Kelas</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $jadwal->count() }} sesi / minggu
                            </span>
                        </td>
                    </tr>
                </table>

                <div class="d-flex gap-2 justify-content-center mt-2">
                    <a href="{{ route('guru.edit', $guru) }}"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('guru.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Jadwal Mengajar --}}
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar3 me-2"></i>Jadwal Mengajar
            </div>
            <div class="card-body">
                @if($jadwal->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                        <p class="mt-2">Belum ada jadwal mengajar</p>
                    </div>
                @else
                    @php
                        $hariUrutan = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                        $jadwalPerHari = $jadwal->groupBy('hari');
                        $warnaHari = [
                            'Senin'  => 'primary', 'Selasa' => 'success',
                            'Rabu'   => 'warning', 'Kamis'  => 'info',
                            'Jumat'  => 'danger',  'Sabtu'  => 'secondary'
                        ];
                    @endphp

                    @foreach($hariUrutan as $hari)
                        @if(isset($jadwalPerHari[$hari]))
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">
                                <span class="badge bg-{{ $warnaHari[$hari] }} me-2">
                                    {{ $hari }}
                                </span>
                                <small class="text-muted">
                                    {{ $jadwalPerHari[$hari]->count() }} sesi
                                </small>
                            </h6>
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
                                    <tr>
                                        <td>
                                            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ $j->kelas->nama_kelas ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ $j->mata_pelajaran }}</td>
                                        <td>
                                            @php
                                                $menit = \Carbon\Carbon::parse($j->jam_mulai)
                                                            ->diffInMinutes(\Carbon\Carbon::parse($j->jam_selesai));
                                                $jam   = floor($menit / 60);
                                                $sisa  = $menit % 60;
                                            @endphp
                                            <small class="text-muted">
                                                {{ $jam > 0 ? $jam.'j ' : '' }}{{ $sisa > 0 ? $sisa.'m' : '' }}
                                            </small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </div>

</div>
@endsection