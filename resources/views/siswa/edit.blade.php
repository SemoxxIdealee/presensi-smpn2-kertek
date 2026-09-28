@extends('layouts.app')

@section('page-title', 'Edit Siswa')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .crop-container { max-height: 350px; background:#f8f9fa; border-radius:8px; overflow:hidden; }
    .crop-container img { max-width:100%; display:block; }
    .preview-box { width:100px; height:100px; border-radius:50%; overflow:hidden; border:3px solid #dee2e6; }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil me-2"></i>Edit Data Siswa
            </div>
            <div class="card-body">
                <form action="{{ route('siswa.update', $siswa) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}">
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NISN <span class="text-danger">*</span></label>
                            <input type="text" name="nisn"
                                   class="form-control @error('nisn') is-invalid @enderror"
                                   value="{{ old('nisn', $siswa->nisn) }}">
                            @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NIS</label>
                            <input type="text" name="nis"
                                   class="form-control @error('nis') is-invalid @enderror"
                                   value="{{ old('nis', $siswa->nis) }}">
                            @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- FOTO DENGAN CROP --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Siswa</label>

                        @if($siswa->foto)
                        <div id="fotoSaatIni" class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $siswa->foto) }}"
                                 width="80" height="80"
                                 style="border-radius:8px; object-fit:cover; border:2px solid #dee2e6;">
                            <div>
                                <small class="text-muted d-block">Foto saat ini</small>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="btnUbahFoto">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ubah Foto
                                </button>
                            </div>
                        </div>
                        @endif

                        <div id="areaInputFoto" @if($siswa->foto) style="display:none;" @endif>
                            <input type="file" id="inputFoto" accept="image/*" class="form-control mb-1">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                        </div>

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

                        <div id="hasilCrop" style="display:none;" class="mt-2">
                            <div class="d-flex align-items-center gap-3">
                                <img id="previewHasil" src="" width="80" height="80"
                                     style="border-radius:8px; object-fit:cover; border:2px solid #28a745;">
                                <div>
                                    <span class="badge bg-success mb-1">
                                        <i class="bi bi-check-circle me-1"></i>Foto baru siap diupload
                                    </span><br>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="btnGantiFoto">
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
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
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
const inputFoto    = document.getElementById('inputFoto');
const imageToCrop  = document.getElementById('imageToCrop');
const cropArea     = document.getElementById('cropArea');
const hasilCrop    = document.getElementById('hasilCrop');
const previewHasil = document.getElementById('previewHasil');
const fotoCrop     = document.getElementById('fotoCrop');

const btnUbahFoto = document.getElementById('btnUbahFoto');
if (btnUbahFoto) {
    btnUbahFoto.addEventListener('click', function () {
        document.getElementById('areaInputFoto').style.display = 'block';
        document.getElementById('fotoSaatIni').style.display = 'none';
    });
}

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
            aspectRatio: 1, viewMode: 1,
            preview: '#previewBox', autoCropArea: 0.8,
        });
    };
    reader.readAsDataURL(file);
});

document.getElementById('btnCrop').addEventListener('click', function () {
    if (!cropper) return;
    const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
    const base64 = canvas.toDataURL('image/jpeg', 0.85);
    fotoCrop.value = base64;
    previewHasil.src = base64;
    cropArea.style.display = 'none';
    hasilCrop.style.display = 'flex';
    cropper.destroy(); cropper = null;
});

document.getElementById('btnBatalCrop').addEventListener('click', function () {
    cropArea.style.display = 'none';
    inputFoto.value = '';
    if (cropper) { cropper.destroy(); cropper = null; }
});

document.getElementById('btnGantiFoto').addEventListener('click', function () {
    hasilCrop.style.display = 'none';
    fotoCrop.value = '';
    inputFoto.value = '';
    inputFoto.click();
});
</script>
@endpush