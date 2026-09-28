@extends('layouts.app')

@section('page-title', 'Manajemen Akun')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-gear me-2"></i>Manajemen Akun</span>
        <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Akun
        </a>
    </div>
    <div class="card-body">

        {{-- Search --}}
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-4">
                <input type="text" id="searchUser" class="form-control form-control-sm"
                       placeholder="Cari nama / email...">
            </div>
            <div class="col-auto">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                            type="button" id="btnFilterRole"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="bi bi-funnel me-1"></i> Filter Role
                        <span id="badgeFilterRole" class="badge bg-primary ms-1"
                              style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu p-3" style="min-width:180px;">
                        <p class="fw-semibold mb-2" style="font-size:13px;">Pilih Role:</p>
                        <div class="form-check mb-1">
                            <input class="form-check-input checkRole" type="checkbox"
                                   value="Admin" id="roleAdmin">
                            <label class="form-check-label" for="roleAdmin"
                                   style="font-size:13px;">Admin</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input checkRole" type="checkbox"
                                   value="Guru" id="roleGuru">
                            <label class="form-check-label" for="roleGuru"
                                   style="font-size:13px;">Guru</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input checkRole" type="checkbox"
                                   value="Walikelas" id="roleWalikelas">
                            <label class="form-check-label" for="roleWalikelas"
                                   style="font-size:13px;">Walikelas</label>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary btn-sm flex-fill"
                                    id="btnApplyRole">
                                <i class="bi bi-check me-1"></i> Apply
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill"
                                    id="btnResetRole">
                                <i class="bi bi-x me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-hover align-middle" id="tableUser">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Guru</th>
                    <th>Kelas</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @php
                            $warna = [
                                'admin'     => 'danger',
                                'guru'      => 'primary',
                                'walikelas' => 'success',
                            ];
                        @endphp
                        <span class="badge bg-{{ $warna[$u->role] ?? 'secondary' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>
                    <td>{{ $u->guru->nama_lengkap ?? '-' }}</td>
                    <td>{{ $u->kelas->nama_kelas ?? '-' }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('user.edit', $u) }}">
                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit Akun
                                    </a>
                                </li>
                                @if($u->id !== auth()->id())
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('user.destroy', $u) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Hapus
                                        </button>
                                    </form>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Belum ada akun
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
let roleAktif = [];

function filterTable() {
    const keyword = document.getElementById('searchUser').value.toLowerCase();

    document.querySelectorAll('#tableUser tbody tr').forEach(row => {
        const text    = row.innerText.toLowerCase();
        const roleRow = row.querySelector('td:nth-child(4)')?.innerText.trim() ?? '';

        const keywordMatch = keyword === '' || text.includes(keyword);
        const roleMatch    = roleAktif.length === 0 || roleAktif.includes(roleRow);

        row.style.display = keywordMatch && roleMatch ? '' : 'none';
    });
}

document.getElementById('searchUser').addEventListener('keyup', filterTable);

document.getElementById('btnApplyRole').addEventListener('click', function () {
    roleAktif = [];
    document.querySelectorAll('.checkRole:checked').forEach(c => roleAktif.push(c.value));

    const badge = document.getElementById('badgeFilterRole');
    badge.style.display = roleAktif.length > 0 ? 'inline' : 'none';
    badge.innerText     = roleAktif.length;

    filterTable();
    bootstrap.Dropdown.getInstance(document.getElementById('btnFilterRole')).hide();
});

document.getElementById('btnResetRole').addEventListener('click', function () {
    roleAktif = [];
    document.querySelectorAll('.checkRole').forEach(c => c.checked = false);
    document.getElementById('badgeFilterRole').style.display = 'none';
    document.getElementById('searchUser').value = '';
    filterTable();
});
</script>
@endpush