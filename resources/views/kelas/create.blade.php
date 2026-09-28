@extends('layouts.app')

@section('page-title', 'Tambah Kelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2"></i>Tambah Kelas Baru
            </div>
            <div class="card-body">
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tingkat</label>
                        <select name="tingkat" 
                                class="form-select @error('tingkat') is-invalid @enderror">
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="VII"  {{ old('tingkat') == 'VII'  ? 'selected' : '' }}>Kelas VII</option>
                            <option value="VIII" {{ old('tingkat') == 'VIII' ? 'selected' : '' }}>Kelas VIII</option>
                            <option value="IX"   {{ old('tingkat') == 'IX'   ? 'selected' : '' }}>Kelas IX</option>
                        </select>
                        @error('tingkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" 
                               class="form-control @error('nama_kelas') is-invalid @enderror"
                               value="{{ old('nama_kelas') }}"
                               placeholder="Contoh: VII A, VIII B, IX C">
                        @error('nama_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection