@extends('layouts.app')

@section('page-title', 'Jadwal Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar3 me-2"></i>Jadwal Pelajaran</span>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots me-1"></i> Lainnya
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('jadwal.importForm') }}">
                            <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i> Import Excel
                        </a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
            </a>
        </div>
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-3">
                <input type="text" id="searchJadwal" class="form-control form-control-sm"
                       placeholder="Cari kelas / mapel / guru...">
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterHari"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i> Filter Hari
                        <span id="badgeFilterHari" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:180px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Hari:</p>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                        <div class="form-check mb-1">
                            <input class="form-check-input checkHari" type="checkbox"
                                   value="{{ $hari }}" id="hari{{ $hari }}">
                            <label class="form-check-label" for="hari{{ $hari }}"
                                   style="font-size:13px;">{{ $hari }}</label>
                        </div>
                        @endforeach
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyHari">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetHari">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterKelas"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i> Filter Kelas
                        <span id="badgeFilterKelas" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:200px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Kelas:</p>
                        <div style="max-height:200px; overflow-y:auto;">
                            @foreach(\App\Models\Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get() as $k)
                            <div class="form-check mb-1">
                                <input class="form-check-input checkKelasJadwal" type="checkbox"
                                       value="{{ $k->nama_kelas }}" id="kelasJadwal{{ $k->id }}">
                                <label class="form-check-label" for="kelasJadwal{{ $k->id }}"
                                       style="font-size:13px;">{{ $k->nama_kelas }}</label>
                            </div>
                            @endforeach
                        </div>
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyKelas">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetKelas">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle" id="tableJadwal">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $i => $j)
                <tr data-hari="{{ $j->hari }}">
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @php
                            $warna = [
                                'Senin'  => 'primary', 'Selasa' => 'success',
                                'Rabu'   => 'warning', 'Kamis'  => 'info',
                                'Jumat'  => 'danger',  'Sabtu'  => 'secondary'
                            ];
                        @endphp
                        <span class="badge bg-{{ $warna[$j->hari] ?? 'secondary' }}">
                            {{ $j->hari }}
                        </span>
                    </td>
                    <td>
                        <i class="bi bi-clock me-1 text-muted"></i>
                        {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                    </td>
                    <td>{{ $j->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $j->mata_pelajaran }}</td>
                    <td>{{ $j->guru->nama_lengkap ?? '-' }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('jadwal.edit', $j) }}">
                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit Jadwal
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('jadwal.destroy', $j) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada jadwal pelajaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let hariAktif  = [];
let kelasAktif = [];

function filterTable() {
    const keyword = document.getElementById('searchJadwal').value.toLowerCase();

    document.querySelectorAll('#tableJadwal tbody tr').forEach(row => {
        const text     = row.innerText.toLowerCase();
        const hariRow  = row.dataset.hari ?? '';
        const kelasRow = row.querySelector('td:nth-child(4)')?.innerText.trim() ?? '';

        const keywordMatch = keyword === '' || text.includes(keyword);
        const hariMatch    = hariAktif.length === 0 || hariAktif.includes(hariRow);
        const kelasMatch   = kelasAktif.length === 0 || kelasAktif.includes(kelasRow);

        row.style.display = keywordMatch && hariMatch && kelasMatch ? '' : 'none';
    });
}

document.getElementById('btnApplyHari').addEventListener('click', function () {
    hariAktif = [];
    document.querySelectorAll('.checkHari:checked').forEach(c => hariAktif.push(c.value));

    const badge = document.getElementById('badgeFilterHari');
    badge.style.display = hariAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = hariAktif.length;

    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterHari')).hide();
});

document.getElementById('btnResetHari').addEventListener('click', function () {
    hariAktif = [];
    document.querySelectorAll('.checkHari').forEach(c => c.checked = false);
    document.getElementById('badgeFilterHari').style.display = 'none';
    filterTable();
});

document.getElementById('btnApplyKelas').addEventListener('click', function () {
    kelasAktif = [];
    document.querySelectorAll('.checkKelasJadwal:checked').forEach(c => kelasAktif.push(c.value));

    const badge = document.getElementById('badgeFilterKelas');
    badge.style.display = kelasAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = kelasAktif.length;

    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterKelas')).hide();
});

document.getElementById('btnResetKelas').addEventListener('click', function () {
    kelasAktif = [];
    document.querySelectorAll('.checkKelasJadwal').forEach(c => c.checked = false);
    document.getElementById('badgeFilterKelas').style.display = 'none';
    filterTable();
});

document.getElementById('searchJadwal').addEventListener('keyup', filterTable);
</script>
@endpush