@extends('layouts.app')

@section('page-title', 'Import Data Guru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">

        {{-- Panduan --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Panduan Import
            </div>
            <div class="card-body">
                <p class="mb-2">Format file Excel yang diperlukan:</p>
                <table class="table table-sm table-bordered mb-3">
                    <thead class="table-light">
                        <tr>
                            <th>nama_lengkap</th>
                            <th>nip</th>
                            <th>mata_pelajaran</th>
                            <th>no_hp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Budi Santoso</td>
                            <td>198501012010011001</td>
                            <td>Matematika</td>
                            <td>081234567890</td>
                        </tr>
                        <tr>
                            <td>Siti Aminah</td>
                            <td>197803152005012002</td>
                            <td>Bahasa Indonesia</td>
                            <td>082345678901</td>
                        </tr>
                    </tbody>
                </table>
                <ul class="mb-3" style="font-size:13px;">
                    <li>Kolom <strong>nama_lengkap</strong> dan <strong>mata_pelajaran</strong> wajib diisi</li>
                    <li>Kolom <strong>nip</strong> dan <strong>no_hp</strong> boleh kosong</li>
                    <li>NIP yang sudah terdaftar akan dilewati (tidak duplikat)</li>
                    <li>Setelah import, buat akun login guru via menu <strong>Manajemen Akun</strong></li>
                </ul>
                <a href="{{ route('guru.template') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-download me-1"></i> Download Template Excel
                </a>
            </div>
        </div>

        {{-- Form Import --}}
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-earmark-arrow-up me-2"></i>Upload File Excel
            </div>
            <div class="card-body">

                {{-- Error import --}}
                @if(session('import_errors') && count(session('import_errors')) > 0)
                <div class="alert alert-warning alert-dismissible fade show">
                    <strong><i class="bi bi-exclamation-triangle me-1"></i>
                        Beberapa data gagal diimport:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach(session('import_errors') as $err)
                            <li style="font-size:13px;">{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('guru.import') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Pilih File Excel <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="file"
                               class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx,.xls">
                        <small class="text-muted">Format: .xlsx atau .xls, maksimal 5MB</small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-1"></i> Import Sekarang
                        </button>
                        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection