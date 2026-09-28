@extends('layouts.app')

@section('page-title', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2"></i>Data Siswa</span>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots me-1"></i> Lainnya
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('siswa.arsip') }}">
                            <i class="bi bi-archive me-2 text-secondary"></i> Arsip Siswa
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('siswa.naikKelas') }}">
                            <i class="bi bi-arrow-up-circle me-2 text-warning"></i> Naik Kelas
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('siswa.importForm') }}">
                            <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i> Import Excel
                        </a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Siswa
            </a>
        </div>
    </div>
    <div class="card-body">

        {{-- Detail error import --}}
        @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="alert alert-warning alert-dismissible fade show">
            <strong>Detail error:</strong>
            <ul class="mb-0 mt-2">
                @foreach(session('import_errors') as $err)
                    <li style="font-size:13px;">{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Filter --}}
        <div class="row g-2 mb-3 align-items-center flex-wrap">
            <div class="col-12 col-md-4">
                <input type="text" id="searchSiswa" class="form-control form-control-sm"
                       placeholder="Cari nama / NISN...">
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterKelas"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i>
                        Filter Kelas
                        <span id="badgeFilter" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:220px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Kelas:</p>
                        <div style="max-height:200px; overflow-y:auto;">
                            @foreach(\App\Models\Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get() as $k)
                            <div class="form-check mb-1">
                                <input class="form-check-input checkKelas" type="checkbox"
                                       value="{{ $k->nama_kelas }}"
                                       id="kelas{{ $k->id }}">
                                <label class="form-check-label" for="kelas{{ $k->id }}"
                                       style="font-size:13px;">
                                    {{ $k->nama_kelas }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyFilter">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetFilter">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <select id="filterJK" class="form-select form-select-sm">
                    <option value="">Semua JK</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tableSiswa">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th width="50">Foto</th>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th width="50">QR</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $i => $s)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if($s->foto)
                                <img src="{{ asset('storage/' . $s->foto) }}"
                                     width="38" height="38"
                                     style="border-radius:50%; object-fit:cover;">
                            @else
                                <div style="width:38px; height:38px; border-radius:50%;
                                            background:#e0e0e0; display:flex;
                                            align-items:center; justify-content:center;">
                                    <i class="bi bi-person" style="color:#999;"></i>
                                </div>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">{{ $s->nama_lengkap }}</td>
                        <td><code>{{ $s->nisn }}</code></td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $s->jenis_kelamin == 'L' ? 'bg-primary' : '' }}"
                                  style="{{ $s->jenis_kelamin == 'P' ? 'background:#e91e8c!important;' : '' }}">
                                {{ $s->jenis_kelamin == 'L' ? 'L' : 'P' }}
                            </span>
                        </td>
                        <td>
                            @if($s->qr_code)
                                <img src="{{ asset('storage/' . $s->qr_code) }}"
                                     width="32" height="32">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle"
                                        type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('siswa.show', $s) }}">
                                            <i class="bi bi-eye me-2 text-info"></i> Lihat Detail
                                        </a>
                                    </li>
                                    <li>
                                        <button class="dropdown-item"
                                                onclick="bukaModalStatus({{ $s->id }}, '{{ $s->nama_lengkap }}', '{{ $s->status }}')">
                                            <i class="bi bi-person-check me-2 text-secondary"></i> Update Status
                                        </button>
                                    </li>
                                    @if($s->qr_code)
                                    <li>
                                        <a class="dropdown-item" href="{{ route('siswa.downloadQr', $s) }}">
                                            <i class="bi bi-qr-code me-2 text-success"></i> Download QR
                                        </a>
                                    </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('siswa.edit', $s) }}">
                                            <i class="bi bi-pencil me-2 text-warning"></i> Edit Data
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('siswa.destroy', $s) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus data siswa ini?')">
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
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data siswa
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Update Status --}}
<div class="modal fade" id="modalStatus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-check me-2"></i>Update Status Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formStatus" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p class="fw-bold mb-3" id="modalNamaSiswa"></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <div class="d-flex gap-2">
                            <button type="button"
                                    class="btn btn-outline-success flex-fill btnStatus"
                                    data-status="aktif">
                                <i class="bi bi-check-circle me-1"></i> Aktif
                            </button>
                            <button type="button"
                                    class="btn btn-outline-primary flex-fill btnStatus"
                                    data-status="lulus">
                                <i class="bi bi-mortarboard me-1"></i> Lulus
                            </button>
                            <button type="button"
                                    class="btn btn-outline-danger flex-fill btnStatus"
                                    data-status="keluar">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </div>
                        <input type="hidden" name="status" id="inputStatus">
                    </div>
                    <div id="fieldTahunLulus" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tahun Lulus</label>
                            <input type="number" name="tahun_lulus" class="form-control"
                                   value="{{ now()->year }}" min="2000" max="2100">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan_status" class="form-control"
                                  rows="2" id="inputKeterangan"
                                  placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let kelasAktif = [];

function filterTable() {
    const keyword = document.getElementById('searchSiswa').value.toLowerCase();
    const jk      = document.getElementById('filterJK').value.toLowerCase();

    document.querySelectorAll('#tableSiswa tbody tr').forEach(row => {
        const text     = row.innerText.toLowerCase();
        const kelasRow = row.querySelector('td:nth-child(5)')?.innerText.trim() ?? '';
        const jkRow    = row.querySelector('td:nth-child(6)')?.innerText.toLowerCase() ?? '';

        const keywordMatch = keyword === '' || text.includes(keyword);
        const kelasMatch   = kelasAktif.length === 0 || kelasAktif.includes(kelasRow);
        const jkMatch      = jk === '' || jkRow.includes(jk);

        row.style.display = keywordMatch && kelasMatch && jkMatch ? '' : 'none';
    });
}

document.getElementById('btnApplyFilter').addEventListener('click', function () {
    kelasAktif = [];
    document.querySelectorAll('.checkKelas:checked').forEach(c => kelasAktif.push(c.value));
    const badge = document.getElementById('badgeFilter');
    badge.style.display = kelasAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = kelasAktif.length;
    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterKelas')).hide();
});

document.getElementById('btnResetFilter').addEventListener('click', function () {
    kelasAktif = [];
    document.querySelectorAll('.checkKelas').forEach(c => c.checked = false);
    document.getElementById('badgeFilter').style.display = 'none';
    document.getElementById('searchSiswa').value = '';
    document.getElementById('filterJK').value    = '';
    filterTable();
});

document.getElementById('searchSiswa').addEventListener('keyup', filterTable);
document.getElementById('filterJK').addEventListener('change', filterTable);

function bukaModalStatus(id, nama, statusSaatIni) {
    document.getElementById('modalNamaSiswa').innerText = nama;
    document.getElementById('formStatus').action = '/siswa/' + id + '/status';
    document.getElementById('inputStatus').value = statusSaatIni;
    document.getElementById('inputKeterangan').value = '';

    document.querySelectorAll('.btnStatus').forEach(b => {
        b.classList.remove('active');
        if (b.dataset.status === statusSaatIni) b.classList.add('active');
    });

    document.getElementById('fieldTahunLulus').style.display =
        statusSaatIni === 'lulus' ? 'block' : 'none';

    new bootstrap.Modal(document.getElementById('modalStatus')).show();
}

document.querySelectorAll('.btnStatus').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.btnStatus').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('inputStatus').value = this.dataset.status;
        document.getElementById('fieldTahunLulus').style.display =
            this.dataset.status === 'lulus' ? 'block' : 'none';
    });
});
</script>
@endpush