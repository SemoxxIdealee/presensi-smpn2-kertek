@extends('layouts.app')

@section('page-title', 'Detail Siswa')

@push('styles')
<style>
    #videoWajah {
        width: 100%;
        border-radius: 12px;
        transform: scaleX(-1);
    }
    #canvasWajah {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        transform: scaleX(-1);
    }
    .video-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #000;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill me-2"></i>Detail Siswa</span>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row">

                    {{-- Foto Siswa --}}
                    <div class="col-md-4 text-center mb-3">
                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}"
                                 width="150" height="150"
                                 style="border-radius:12px; object-fit:cover;
                                        border:3px solid #dee2e6;">
                        @else
                            <div style="width:150px; height:150px; border-radius:12px;
                                        background:#e0e0e0; display:flex;
                                        align-items:center; justify-content:center;
                                        margin:0 auto;">
                                <i class="bi bi-person" style="font-size:50px; color:#999;"></i>
                            </div>
                        @endif
                        <h6 class="mt-2 mb-0 fw-bold">{{ $siswa->nama_lengkap }}</h6>
                        <small class="text-muted">{{ $siswa->kelas->nama_kelas ?? '-' }}</small>
                    </div>

                    {{-- Data Siswa --}}
                    <div class="col-md-4 mb-3">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">NISN</td>
                                <td><code>{{ $siswa->nisn }}</code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">NIS</td>
                                <td>{{ $siswa->nis ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kelas</td>
                                <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">JK</td>
                                <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td>
                                    <span class="badge
                                        {{ $siswa->status == 'aktif' ? 'bg-success' :
                                           ($siswa->status == 'lulus' ? 'bg-primary' : 'bg-danger') }}">
                                        {{ ucfirst($siswa->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- QR Code + Face ID --}}
                    <div class="col-md-4 mb-3">

                        {{-- QR Code --}}
                        <p class="text-muted mb-1" style="font-size:13px;">QR Code Presensi</p>
                        @if($siswa->qr_code)
                            <img src="{{ asset('storage/' . $siswa->qr_code) }}"
                                 width="120" height="120"
                                 style="border:2px solid #dee2e6; border-radius:8px; padding:5px;">
                            <div class="mt-2">
                                <a href="{{ route('siswa.downloadQr', $siswa) }}"
                                   class="btn btn-sm btn-success">
                                    <i class="bi bi-download me-1"></i> Download QR
                                </a>
                            </div>
                        @else
                            <span class="text-muted">QR Code belum dibuat</span>
                        @endif

                        {{-- Face ID --}}
                        <p class="text-muted mb-1 mt-3" style="font-size:13px;">Face ID</p>
                        @if($siswa->face_descriptor)
                            <span class="badge bg-success d-block mb-2">
                                <i class="bi bi-check-circle me-1"></i>Wajah terdaftar
                            </span>
                        @else
                            <span class="badge bg-warning text-dark d-block mb-2">
                                <i class="bi bi-exclamation-circle me-1"></i>Belum terdaftar
                            </span>
                        @endif
                        <button class="btn btn-sm btn-primary" id="btnDaftarWajah">
                            <i class="bi bi-camera me-1"></i>
                            {{ $siswa->face_descriptor ? 'Update Wajah' : 'Daftar Wajah' }}
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Daftar Wajah --}}
<div class="modal fade" id="modalWajah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-bounding-box me-2"></i>
                    Daftarkan Wajah — {{ $siswa->nama_lengkap }}
                </h5>
                <button type="button" class="btn-close" id="btnTutupModal"
                        data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="video-container mb-3">
                    <video id="videoWajah" autoplay muted playsinline></video>
                    <canvas id="canvasWajah"></canvas>
                </div>

                <div id="statusWajah" class="text-center mb-2 text-muted">
                    <div class="spinner-border spinner-border-sm me-2"></div>
                    Memuat model AI...
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary" id="btnCapture" disabled>
                        <i class="bi bi-camera me-1"></i> Capture & Simpan Wajah
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
let stream       = null;
let modelsLoaded = false;
let isCapturing  = false;

const btnDaftar  = document.getElementById('btnDaftarWajah');
const btnCapture = document.getElementById('btnCapture');
const statusEl   = document.getElementById('statusWajah');
const videoEl    = document.getElementById('videoWajah');
const canvasEl   = document.getElementById('canvasWajah');

// CSRF Token
const csrfToken  = '{{ csrf_token() }}';
const saveFaceUrl = '{{ route("siswa.saveFace", $siswa->id) }}';

// Buka modal
btnDaftar.addEventListener('click', async function () {
    new bootstrap.Modal(document.getElementById('modalWajah')).show();
    await muatModelDanKamera();
});

// Tutup modal → stop kamera
document.getElementById('modalWajah').addEventListener('hidden.bs.modal', stopKamera);

async function muatModelDanKamera() {
    try {
        if (!modelsLoaded) {
            statusEl.innerHTML =
                '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model 1/3...';
            await faceapi.nets.tinyFaceDetector.loadFromUri('/face-models');

            statusEl.innerHTML =
                '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model 2/3...';
            await faceapi.nets.faceLandmark68Net.loadFromUri('/face-models');

            statusEl.innerHTML =
                '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model 3/3...';
            await faceapi.nets.faceRecognitionNet.loadFromUri('/face-models');

            modelsLoaded = true;
        }

        statusEl.innerHTML =
            '<div class="spinner-border spinner-border-sm me-2"></div> Membuka kamera...';

        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: 640, height: 480 }
        });

        videoEl.srcObject = stream;

        videoEl.addEventListener('loadedmetadata', () => {
            canvasEl.width  = videoEl.videoWidth;
            canvasEl.height = videoEl.videoHeight;
            deteksiWajah();
        });

    } catch (err) {
        console.error('Error:', err);
        statusEl.innerHTML =
            '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>' +
            'Error: ' + err.message + '</span>';
    }
}

async function deteksiWajah() {
    const ctx = canvasEl.getContext('2d');

    const loop = async () => {
        if (!stream) return;

        try {
            const detections = await faceapi
                .detectAllFaces(videoEl, new faceapi.TinyFaceDetectorOptions({
                    inputSize: 224,
                    scoreThreshold: 0.5
                }))
                .withFaceLandmarks()
                .withFaceDescriptors();

            ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);

            if (detections.length === 1) {
                faceapi.draw.drawDetections(canvasEl, detections);
                statusEl.innerHTML =
                    '<span class="text-success">' +
                    '<i class="bi bi-check-circle me-1"></i>' +
                    'Wajah terdeteksi! Klik Capture.</span>';
                btnCapture.disabled = false;
            } else if (detections.length === 0) {
                statusEl.innerHTML =
                    '<span class="text-warning">' +
                    '<i class="bi bi-exclamation-circle me-1"></i>' +
                    'Arahkan wajah ke kamera...</span>';
                btnCapture.disabled = true;
            } else {
                statusEl.innerHTML =
                    '<span class="text-danger">' +
                    '<i class="bi bi-x-circle me-1"></i>' +
                    'Hanya 1 wajah yang diperbolehkan!</span>';
                btnCapture.disabled = true;
            }
        } catch (e) {
            console.error('Deteksi error:', e);
        }

        setTimeout(loop, 200);
    };

    loop();
}

// Capture & Simpan
btnCapture.addEventListener('click', async function () {
    if (isCapturing) return;
    isCapturing = true;

    this.disabled = true;
    this.innerHTML =
        '<div class="spinner-border spinner-border-sm me-2"></div> Menyimpan...';

    try {
        const detection = await faceapi
            .detectSingleFace(videoEl, new faceapi.TinyFaceDetectorOptions({
                inputSize: 224,
                scoreThreshold: 0.5
            }))
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            statusEl.innerHTML =
                '<span class="text-danger">Wajah tidak terdeteksi, coba lagi!</span>';
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
            isCapturing = false;
            return;
        }

        const descriptor = Array.from(detection.descriptor);

        console.log('Mengirim ke:', saveFaceUrl);
        console.log('CSRF:', csrfToken);

        const response = await fetch(saveFaceUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                face_descriptor: JSON.stringify(descriptor)
            })
        });

        const text = await response.text();
        console.log('Response status:', response.status);
        console.log('Response body:', text);

        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Parse error:', e);
            statusEl.innerHTML =
                '<span class="text-danger">Error: Response tidak valid</span>';
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
            isCapturing = false;
            return;
        }

        if (data.success) {
            statusEl.innerHTML =
                '<span class="text-success">' +
                '<i class="bi bi-check-circle me-1"></i>' +
                'Wajah berhasil disimpan!</span>';
            stopKamera();
            setTimeout(() => {
                bootstrap.Modal.getInstance(
                    document.getElementById('modalWajah')
                )?.hide();
                location.reload();
            }, 1500);
        } else {
            statusEl.innerHTML =
                '<span class="text-danger">Gagal: ' +
                (data.message ?? 'Unknown error') + '</span>';
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
        }

    } catch (err) {
        console.error('Fetch error:', err);
        statusEl.innerHTML =
            '<span class="text-danger">Error: ' + err.message + '</span>';
        this.disabled = false;
        this.innerHTML = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
    }

    isCapturing = false;
});

function stopKamera() {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    btnCapture.disabled = true;
    btnCapture.innerHTML = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
    isCapturing = false;
}
</script>
@endpush