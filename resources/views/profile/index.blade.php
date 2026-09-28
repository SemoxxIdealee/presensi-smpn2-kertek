@extends('layouts.app')

@section('page-title', 'Profile Saya')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .crop-container { max-height:350px; background:#f8f9fa; border-radius:8px; overflow:hidden; }
    .crop-container img { max-width:100%; display:block; }
    .preview-box { width:100px; height:100px; border-radius:50%; overflow:hidden; border:3px solid #dee2e6; }
    .profile-foto {
        width: 100px; height: 100px;
        border-radius: 50%; object-fit: cover;
        border: 4px solid #1565C0;
        flex-shrink: 0;
    }
    .profile-foto-placeholder {
        width: 100px; height: 100px;
        border-radius: 50%; background: #e0e0e0;
        display: flex; align-items: center;
        justify-content: center;
        border: 4px solid #1565C0;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">

        {{-- Info Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    @if($guru->foto)
                        <img src="{{ asset('storage/' . $guru->foto) }}" class="profile-foto">
                    @else
                        <div class="profile-foto-placeholder">
                            <i class="bi bi-person" style="font-size:40px; color:#999;"></i>
                        </div>
                    @endif
                    <div>
                        <h5 class="mb-1 fw-bold">{{ $guru->nama_lengkap }}</h5>
                        <div class="text-muted mb-1" style="font-size:14px;">
                            <i class="bi bi-book me-1"></i>{{ $guru->mata_pelajaran }}
                        </div>
                        <div class="text-muted mb-1" style="font-size:13px;">
                            <i class="bi bi-envelope me-1"></i>{{ $user->email }}
                        </div>
                        @if($guru->no_hp)
                        <div class="text-muted" style="font-size:13px;">
                            <i class="bi bi-phone me-1"></i>{{ $guru->no_hp }}
                        </div>
                        @endif
                        <div class="mt-2">
                            <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                            @if($user->isWalikelas() && $user->kelas)
                                <span class="badge bg-success ms-1">
                                    Walikelas {{ $user->kelas->nama_kelas }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Edit --}}
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil me-2"></i>Edit Profile
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold mb-3 text-muted">Data Akun</h6>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Nama Akun <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-3 text-muted">Data Guru</h6>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_lengkap"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap', $guru->nama_lengkap) }}">
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">NIP</label>
                            <input type="text" name="nip"
                                   class="form-control @error('nip') is-invalid @enderror"
                                   value="{{ old('nip', $guru->nip) }}">
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Mata Pelajaran <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="mata_pelajaran"
                                   class="form-control @error('mata_pelajaran') is-invalid @enderror"
                                   value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}">
                            @error('mata_pelajaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label fw-semibold">No. HP</label>
                            <input type="text" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $guru->no_hp) }}">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Foto dengan Crop --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto</label>

                        @if($guru->foto)
                        <div id="fotoSaatIni" class="mb-2 d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $guru->foto) }}"
                                 width="70" height="70"
                                 style="border-radius:8px; object-fit:cover;
                                        border:2px solid #dee2e6; flex-shrink:0;">
                            <div>
                                <small class="text-muted d-block">Foto saat ini</small>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary mt-1"
                                        id="btnUbahFoto">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ubah Foto
                                </button>
                            </div>
                        </div>
                        @endif

                        <div id="areaInputFoto" @if($guru->foto) style="display:none;" @endif>
                            <input type="file" id="inputFoto" accept="image/*"
                                   class="form-control mb-1">
                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengubah foto
                            </small>
                        </div>

                        <div id="cropArea" class="mt-3" style="display:none;">
                            <div class="crop-container mb-3">
                                <img id="imageToCrop" src="">
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                                <div>
                                    <p class="mb-1 text-muted" style="font-size:12px;">Preview:</p>
                                    <div class="preview-box" id="previewBox"></div>
                                </div>
                                <div>
                                    <button type="button"
                                            class="btn btn-success btn-sm d-block mb-2"
                                            id="btnCrop">
                                        <i class="bi bi-scissors me-1"></i> Crop & Gunakan
                                    </button>
                                    <button type="button"
                                            class="btn btn-secondary btn-sm d-block"
                                            id="btnBatalCrop">
                                        <i class="bi bi-x me-1"></i> Batal
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="hasilCrop" style="display:none;" class="mt-2">
                            <div class="d-flex align-items-center gap-3">
                                <img id="previewHasil" src="" width="70" height="70"
                                     style="border-radius:8px; object-fit:cover;
                                            border:2px solid #28a745; flex-shrink:0;">
                                <div>
                                    <span class="badge bg-success mb-1">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Foto baru siap diupload
                                    </span><br>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary mt-1"
                                            id="btnGantiFoto">
                                        <i class="bi bi-arrow-repeat me-1"></i> Ganti Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="foto_crop" id="fotoCrop">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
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
        document.getElementById('fotoSaatIni').style.display   = 'none';
    });
}

inputFoto.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        imageToCrop.src = e.target.result;
        cropArea.style.display  = 'block';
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
    fotoCrop.value          = base64;
    previewHasil.src        = base64;
    cropArea.style.display  = 'none';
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