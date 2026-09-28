@extends('layouts.app')

@section('page-title', 'Edit Guru')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .crop-container {
        max-height: 350px;
        background: #f8f9fa;
        border-radius: 8px;
        overflow: hidden;
    }
    .crop-container img { max-width: 100%; display: block; }
    .preview-box {
        width: 100px; height: 100px;
        border-radius: 50%; overflow: hidden;
        border: 3px solid #dee2e6; background: #f8f9fa;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil me-2"></i>Edit Data Guru
            </div>
            <div class="card-body">
                <form action="{{ route('guru.update', $guru) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap"
                               class="form-control @error('nama_lengkap') is-invalid @enderror"
                               value="{{ old('nama_lengkap', $guru->nama_lengkap) }}">
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIP</label>
                        <input type="text" name="nip"
                               class="form-control @error('nip') is-invalid @enderror"
                               value="{{ old('nip', $guru->nip) }}">
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" name="mata_pelajaran"
                               class="form-control @error('mata_pelajaran') is-invalid @enderror"
                               value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}">
                        @error('mata_pelajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $guru->no_hp) }}">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FOTO DENGAN CROP --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto</label>

                        {{-- Foto saat ini --}}
                        @if($guru->foto)
                        <div id="fotoSaatIni" class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $guru->foto) }}"
                                 width="80" height="80"
                                 style="border-radius:8px; object-fit:cover; border:2px solid #dee2e6;">
                            <div>
                                <small class="text-muted d-block">Foto saat ini</small>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-1"
                                        id="btnUbahFoto">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ubah Foto
                                </button>
                            </div>
                        </div>
                        @endif

                        {{-- Input file --}}
                        <div id="areaInputFoto" @if($guru->foto) style="display:none;" @endif>
                            <input type="file" id="inputFoto" accept="image/*" class="form-control mb-1">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maks 2MB.
                                Kosongkan jika tidak ingin mengubah foto.</small>
                        </div>

                        {{-- Area crop --}}
                        <div id="cropArea" class="mt-3" style="display:none;">
                            <div class="crop-container mb-3">
                                <img id="imageToCrop" src="">
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div>
                                    <p class="mb-1 text-muted" style="font-size:12px;">Preview:</p>
                                    <div class="preview-box" id="previewBox"></div>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success btn-sm d-block mb-2" id="btnCrop">
                                        <i class="bi bi-scissors me-1"></i> Crop & Gunakan
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm d-block" id="btnBatalCrop">
                                        <i class="bi bi-x me-1"></i> Batal
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Preview hasil crop --}}
                        <div id="hasilCrop" style="display:none;" class="mt-2">
                            <div class="d-flex align-items-center gap-3">
                                <img id="previewHasil" src="" width="80" height="80"
                                     style="border-radius:8px; object-fit:cover; border:2px solid #28a745;">
                                <div>
                                    <span class="badge bg-success mb-1">
                                        <i class="bi bi-check-circle me-1"></i>Foto baru siap diupload
                                    </span><br>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1"
                                            id="btnGantiFoto">
                                        <i class="bi bi-arrow-repeat me-1"></i> Ganti Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="foto_crop" id="fotoCrop">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Update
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

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
let cropper = null;

const inputFoto   = document.getElementById('inputFoto');
const imageToCrop = document.getElementById('imageToCrop');
const cropArea    = document.getElementById('cropArea');
const hasilCrop   = document.getElementById('hasilCrop');
const previewHasil = document.getElementById('previewHasil');
const fotoCrop    = document.getElementById('fotoCrop');

// Tombol ubah foto (khusus edit)
const btnUbahFoto = document.getElementById('btnUbahFoto');
if (btnUbahFoto) {
    btnUbahFoto.addEventListener('click', function () {
        document.getElementById('areaInputFoto').style.display = 'block';
        document.getElementById('fotoSaatIni').style.display = 'none';
    });
}

// Saat pilih file
inputFoto.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        imageToCrop.src = e.target.result;
        cropArea.style.display = 'block';
        hasilCrop.style.display = 'none';
        fotoCrop.value = '';

        if (cropper) cropper.destroy();
        cropper = new Cropper(imageToCrop, {
            aspectRatio: 1,
            viewMode: 1,
            preview: '#previewBox',
            autoCropArea: 0.8,
        });
    };
    reader.readAsDataURL(file);
});

// Tombol crop
document.getElementById('btnCrop').addEventListener('click', function () {
    if (!cropper) return;
    const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
    const base64 = canvas.toDataURL('image/jpeg', 0.85);

    fotoCrop.value = base64;
    previewHasil.src = base64;
    cropArea.style.display = 'none';
    hasilCrop.style.display = 'flex';

    cropper.destroy();
    cropper = null;
});

// Tombol batal crop
document.getElementById('btnBatalCrop').addEventListener('click', function () {
    cropArea.style.display = 'none';
    inputFoto.value = '';
    if (cropper) { cropper.destroy(); cropper = null; }
});

// Tombol ganti foto
document.getElementById('btnGantiFoto').addEventListener('click', function () {
    hasilCrop.style.display = 'none';
    fotoCrop.value = '';
    inputFoto.value = '';
    inputFoto.click();
});
</script>
@endpush