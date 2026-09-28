@extends('layouts.app')

@section('page-title', 'Naik Kelas Massal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-arrow-up-circle me-2"></i>Proses Naik Kelas Massal
            </div>
            <div class="card-body">

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Pilih kelas asal, centang siswa yang naik kelas, lalu pilih kelas tujuan.
                    Siswa yang <strong>tidak dicentang</strong> akan tetap di kelas semula (tinggal kelas).
                </div>

                {{-- Pilih Kelas Asal --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Kelas Asal</label>
                    <select id="kelasAsal" class="form-select">
                        <option value="">-- Pilih Kelas Asal --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Daftar Siswa --}}
                <div id="areaSiswa" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">
                            Pilih Siswa yang Naik Kelas
                        </label>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary"
                                    id="btnPilihSemua">
                                <i class="bi bi-check-all me-1"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                    id="btnBatalSemua">
                                <i class="bi bi-x me-1"></i> Batal Semua
                            </button>
                        </div>
                    </div>

                    <div id="listSiswa"
                         style="max-height:300px; overflow-y:auto; border:1px solid #dee2e6;
                                border-radius:8px; padding:10px;">
                        <div class="text-center text-muted py-3" id="loadingSiswa">
                            <div class="spinner-border spinner-border-sm"></div> Memuat...
                        </div>
                    </div>

                    {{-- Form Proses --}}
                    <form action="{{ route('siswa.naikKelas.proses') }}" method="POST"
                          id="formNaikKelas" class="mt-4">
                        @csrf

                        <div id="hiddenSiswaIds"></div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kelas Tujuan</label>
                            <select name="kelas_tujuan_id"
                                    class="form-select @error('kelas_tujuan_id') is-invalid @enderror">
                                <option value="">-- Pilih Kelas Tujuan --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas_tujuan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @error('siswa_ids')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning"
                                    id="btnProses">
                                <i class="bi bi-arrow-up-circle me-1"></i> Proses Naik Kelas
                            </button>
                            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let dataSiswa = [];

document.getElementById('kelasAsal').addEventListener('change', function () {
    const kelasId = this.value;
    if (!kelasId) {
        document.getElementById('areaSiswa').style.display = 'none';
        return;
    }

    document.getElementById('areaSiswa').style.display  = 'block';
    document.getElementById('loadingSiswa').style.display = 'block';
    document.getElementById('listSiswa').innerHTML =
        '<div class="text-center text-muted py-3" id="loadingSiswa"><div class="spinner-border spinner-border-sm"></div> Memuat...</div>';

    fetch('{{ route("siswa.byKelas") }}?kelas_id=' + kelasId)
        .then(res => res.json())
        .then(data => {
            dataSiswa = data;
            renderSiswa(data);
        });
});

function renderSiswa(data) {
    const list = document.getElementById('listSiswa');
    list.innerHTML = '';

    if (data.length === 0) {
        list.innerHTML = '<div class="text-center text-muted py-3">Tidak ada siswa aktif di kelas ini</div>';
        return;
    }

    data.forEach(s => {
        const item = document.createElement('div');
        item.className = 'form-check py-2 border-bottom';
        item.innerHTML = `
            <input class="form-check-input checkSiswa" type="checkbox"
                   value="${s.id}" id="siswa${s.id}" checked>
            <label class="form-check-label" for="siswa${s.id}">
                <span class="fw-semibold">${s.nama_lengkap}</span>
                <span class="text-muted" style="font-size:12px;"> — NISN: ${s.nisn}</span>
            </label>
        `;
        list.appendChild(item);
    });
}

// Pilih semua
document.getElementById('btnPilihSemua').addEventListener('click', function () {
    document.querySelectorAll('.checkSiswa').forEach(c => c.checked = true);
});

// Batal semua
document.getElementById('btnBatalSemua').addEventListener('click', function () {
    document.querySelectorAll('.checkSiswa').forEach(c => c.checked = false);
});

// Proses naik kelas
document.getElementById('btnProses').addEventListener('click', function () {
    const checked = document.querySelectorAll('.checkSiswa:checked');

    if (checked.length === 0) {
        alert('Pilih minimal 1 siswa!');
        return;
    }

    const kelasTujuan = document.querySelector('[name="kelas_tujuan_id"]').value;
    if (!kelasTujuan) {
        alert('Pilih kelas tujuan terlebih dahulu!');
        return;
    }

    if (!confirm(`Yakin memindahkan ${checked.length} siswa ke kelas yang dipilih?`)) return;

    // Inject hidden inputs
    const container = document.getElementById('hiddenSiswaIds');
    container.innerHTML = '';
    checked.forEach(c => {
        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'siswa_ids[]';
        input.value = c.value;
        container.appendChild(input);
    });

    document.getElementById('formNaikKelas').submit();
});
</script>
@endpush