@extends('layouts.app')

@section('page-title', 'Data Kelas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-door-open me-2"></i>Data Kelas</span>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
        </a>
    </div>
    <div class="card-body">

        {{-- Search --}}
        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" id="searchKelas" class="form-control form-control-sm"
                       placeholder="Cari nama kelas / tingkat...">
            </div>
        </div>

        <table class="table table-hover align-middle" id="tableKelas">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jumlah Siswa</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $i => $k)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $k->nama_kelas }}</td>
                    <td>
                        <span class="badge bg-info text-dark">Kelas {{ $k->tingkat }}</span>
                    </td>
                    <td>{{ $k->siswa->count() }} siswa</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('kelas.edit', $k) }}">
                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit Kelas
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('kelas.destroy', $k) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus kelas ini?')">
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
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada data kelas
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
document.getElementById('searchKelas').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#tableKelas tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush