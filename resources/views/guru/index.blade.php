@extends('layouts.app')

@section('page-title', 'Data Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge me-2"></i>Data Guru</span>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots me-1"></i> Lainnya
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('guru.importForm') }}">
                            <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i> Import Excel
                        </a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('guru.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Guru
            </a>
        </div>
    </div>
    <div class="card-body">

        {{-- Filter --}}
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-4">
                <input type="text" id="searchGuru" class="form-control form-control-sm"
                       placeholder="Cari nama / mata pelajaran...">
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterMapel"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i> Filter Mapel
                        <span id="badgeFilterMapel" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:220px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Mata Pelajaran:</p>
                        <div style="max-height:200px; overflow-y:auto;">
                            @foreach($guru->pluck('mata_pelajaran')->unique()->sort() as $mapel)
                            <div class="form-check mb-1">
                                <input class="form-check-input checkMapel" type="checkbox"
                                       value="{{ $mapel }}" id="mapel{{ $loop->index }}">
                                <label class="form-check-label" for="mapel{{ $loop->index }}"
                                       style="font-size:13px;">{{ $mapel }}</label>
                            </div>
                            @endforeach
                        </div>
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyMapel">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetMapel">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle" id="tableGuru">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th width="60">Foto</th>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>No. HP</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guru as $i => $g)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($g->foto)
                            <img src="{{ asset('storage/' . $g->foto) }}"
                                 width="40" height="40"
                                 style="border-radius:50%; object-fit:cover;">
                        @else
                            <div style="width:40px; height:40px; border-radius:50%;
                                        background:#e0e0e0; display:flex;
                                        align-items:center; justify-content:center;">
                                <i class="bi bi-person" style="color:#999;"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $g->nama_lengkap }}</td>
                    <td>{{ $g->nip ?? '-' }}</td>
                    <td>{{ $g->mata_pelajaran }}</td>
                    <td>{{ $g->no_hp ?? '-' }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('guru.show', $g) }}">
                                        <i class="bi bi-eye me-2 text-info"></i> Lihat Detail
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('guru.edit', $g) }}">
                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit Data
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('guru.destroy', $g) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus data guru ini?')">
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
                        Belum ada data guru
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
let mapelAktif = [];

function filterTable() {
    const keyword = document.getElementById('searchGuru').value.toLowerCase();

    document.querySelectorAll('#tableGuru tbody tr').forEach(row => {
        const text     = row.innerText.toLowerCase();
        const mapelRow = row.querySelector('td:nth-child(5)')?.innerText.trim() ?? '';

        const keywordMatch = keyword === '' || text.includes(keyword);
        const mapelMatch   = mapelAktif.length === 0 || mapelAktif.includes(mapelRow);

        row.style.display = keywordMatch && mapelMatch ? '' : 'none';
    });
}

document.getElementById('searchGuru').addEventListener('keyup', filterTable);

document.getElementById('btnApplyMapel').addEventListener('click', function () {
    mapelAktif = [];
    document.querySelectorAll('.checkMapel:checked').forEach(c => mapelAktif.push(c.value));

    const badge = document.getElementById('badgeFilterMapel');
    badge.style.display = mapelAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = mapelAktif.length;

    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterMapel')).hide();
});

document.getElementById('btnResetMapel').addEventListener('click', function () {
    mapelAktif = [];
    document.querySelectorAll('.checkMapel').forEach(c => c.checked = false);
    document.getElementById('badgeFilterMapel').style.display = 'none';
    document.getElementById('searchGuru').value = '';
    filterTable();
});
</script>
@endpush