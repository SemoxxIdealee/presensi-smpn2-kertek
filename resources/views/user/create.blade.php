@extends('layouts.app')

@section('page-title', 'Tambah Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2"></i>Tambah Akun Baru
            </div>
            <div class="card-body">
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select name="role" id="selectRole"
                                class="form-select @error('role') is-invalid @enderror">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin"     {{ old('role') == 'admin'     ? 'selected' : '' }}>Admin</option>
                            <option value="guru"      {{ old('role') == 'guru'      ? 'selected' : '' }}>Guru</option>
                            <option value="walikelas" {{ old('role') == 'walikelas' ? 'selected' : '' }}>Walikelas</option>
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Nama akun">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="Email login">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password">
                        </div>
                    </div>

                    {{-- Pilih Guru (muncul jika role guru/walikelas) --}}
                    <div id="fieldGuru" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Data Guru <span class="text-danger">*</span></label>
                            <select name="guru_id"
                                    class="form-select @error('guru_id') is-invalid @enderror">
                                <option value="">-- Pilih Guru --</option>
                                @foreach($guru as $g)
                                    <option value="{{ $g->id }}"
                                        {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                                        {{ $g->nama_lengkap }} - {{ $g->mata_pelajaran }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guru_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Pilih Kelas (muncul jika role walikelas) --}}
                    <div id="fieldKelas" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Wali Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id"
                                    class="form-select @error('kelas_id') is-invalid @enderror">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('user.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const selectRole  = document.getElementById('selectRole');
const fieldGuru   = document.getElementById('fieldGuru');
const fieldKelas  = document.getElementById('fieldKelas');

function toggleFields() {
    const role = selectRole.value;
    fieldGuru.style.display  = (role === 'guru' || role === 'walikelas') ? 'block' : 'none';
    fieldKelas.style.display = role === 'walikelas' ? 'block' : 'none';
}

selectRole.addEventListener('change', toggleFields);

// Saat load jika ada old value
toggleFields();
</script>
@endpush