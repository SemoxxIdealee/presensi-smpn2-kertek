@extends('layouts.app')

@section('page-title', 'Arsip Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-archive me-2"></i>Arsip Siswa (Lulus/Keluar)</span>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-4">
                <input type="text" id="searchArsip" class="form-control form-control-sm"
                       placeholder="Cari nama / NISN...">
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterStatus"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i> Filter Status
                        <span id="badgeFilterStatus" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:180px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Status:</p>
                        <div class="form-check mb-1">
                            <input class="form-check-input checkStatus" type="checkbox"
                                   value="Lulus" id="statusLulus">
                            <label class="form-check-label" for="statusLulus"
                                   style="font-size:13px;">Lulus</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input checkStatus" type="checkbox"
                                   value="Keluar" id="statusKeluar">
                            <label class="form-check-label" for="statusKeluar"
                                   style="font-size:13px;">Keluar</label>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyStatus">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetStatus">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle" id="tableArsip">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th width="60">Foto</th>
                    <th>Nama Lengkap</th>
                    <th>NISN</th>
                    <th>Kelas Terakhir</th>
                    <th>Status</th>
                    <th>Tahun Lulus</th>
                    <th>Keterangan</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($s->foto)
                            <img src="{{ asset('storage/' . $s->foto) }}"
                                 width="40" height="40"
                                 style="border-radius:50%; object-fit:cover;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;
                                        background:#e0e0e0;display:flex;
                                        align-items:center;justify-content:center;">
                                <i class="bi bi-person" style="color:#999;"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $s->nama_lengkap }}</td>
                    <td><code>{{ $s->nisn }}</code></td>
                    <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $s->status == 'lulus' ? 'bg-primary' : 'bg-danger' }}">
                            {{ ucfirst($s->status) }}
                        </span>
                    </td>
                    <td>{{ $s->tahun_lulus ?? '-' }}</td>
                    <td>{{ $s->keterangan_status ?? '-' }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('siswa.aktifkan', $s) }}"
                                          method="POST"
                                          onsubmit="return confirm('Kembalikan siswa ini ke daftar aktif?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="dropdown-item text-success">
                                            <i class="bi bi-arrow-counterclockwise me-2"></i>
                                            Aktifkan Kembali
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        Tidak ada data arsip siswa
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
let statusAktif = [];

function filterTable() {
    const keyword = document.getElementById('searchArsip').value.toLowerCase();

    document.querySelectorAll('#tableArsip tbody tr').forEach(row => {
        const text      = row.innerText.toLowerCase();
        const statusRow = row.querySelector('td:nth-child(6)')?.innerText.trim() ?? '';

        const keywordMatch = keyword === '' || text.includes(keyword);
        const statusMatch  = statusAktif.length === 0 || statusAktif.includes(statusRow);

        row.style.display = keywordMatch && statusMatch ? '' : 'none';
    });
}

document.getElementById('searchArsip').addEventListener('keyup', filterTable);

document.getElementById('btnApplyStatus').addEventListener('click', function () {
    statusAktif = [];
    document.querySelectorAll('.checkStatus:checked').forEach(c => statusAktif.push(c.value));

    const badge = document.getElementById('badgeFilterStatus');
    badge.style.display = statusAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = statusAktif.length;

    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterStatus')).hide();
});

document.getElementById('btnResetStatus').addEventListener('click', function () {
    statusAktif = [];
    document.querySelectorAll('.checkStatus').forEach(c => c.checked = false);
    document.getElementById('badgeFilterStatus').style.display = 'none';
    document.getElementById('searchArsip').value = '';
    filterTable();
});
</script>
@endpush