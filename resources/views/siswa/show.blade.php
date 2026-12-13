@extends('layouts.app')

@section('page-title', 'Detail Siswa')

@push('styles')
<style>
    .video-container { position: relative; border-radius: 12px; overflow: hidden; background: #000; }
    #videoWajah { width: 100%; display: block; transform: scaleX(-1); }
    #canvasWajah { position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: scaleX(-1); }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill me-2"></i>Detail Siswa</span>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 text-center mb-3">
                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" width="150" height="150"
                                 style="border-radius:12px; object-fit:cover; border:3px solid #dee2e6;">
                        @else
                            <div style="width:150px; height:150px; border-radius:12px; background:#e0e0e0;
                                        display:flex; align-items:center; justify-content:center; margin:0 auto;">
                                <i class="bi bi-person" style="font-size:50px; color:#999;"></i>
                            </div>
                        @endif
                        <h6 class="mt-2 mb-0 fw-bold">{{ $siswa->nama_lengkap }}</h6>
                        <small class="text-muted">{{ $siswa->kelas->nama_kelas ?? '-' }}</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <table class="table table-sm table-borderless">
                            <tr><td class="text-muted">NISN</td><td><code>{{ $siswa->nisn }}</code></td></tr>
                            <tr><td class="text-muted">NIS</td><td>{{ $siswa->nis ?? '-' }}</td></tr>
                            <tr><td class="text-muted">Kelas</td><td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td></tr>
                            <tr><td class="text-muted">JK</td><td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td>
                                    <span class="badge {{ $siswa->status == 'aktif' ? 'bg-success' : ($siswa->status == 'lulus' ? 'bg-primary' : 'bg-danger') }}">
                                        {{ ucfirst($siswa->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-4 text-center mb-3">
                        <p class="text-muted mb-2" style="font-size:13px;">Face ID</p>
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

<div class="modal fade" id="modalWajah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-bounding-box me-2"></i>Daftarkan Wajah — {{ $siswa->nama_lengkap }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="video-container mb-3">
                    <video id="videoWajah" autoplay muted playsinline></video>
                    <canvas id="canvasWajah"></canvas>
                </div>
                <div id="statusWajah" class="text-center mb-2 text-muted">Memuat...</div>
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
const $ = id => document.getElementById(id);
const BTN_LABEL = '<i class="bi bi-camera me-1"></i> Capture & Simpan Wajah';
const OPTS = () => new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 });
const saveUrl = '{{ route("siswa.saveFace", $siswa->id) }}';
const csrf = '{{ csrf_token() }}';

let stream = null, modelsLoaded = false, saving = false, loopId = 0;

$('btnDaftarWajah').addEventListener('click', async () => {
    new bootstrap.Modal($('modalWajah')).show();
    await mulai();
});
$('modalWajah').addEventListener('hidden.bs.modal', stopKamera);

async function mulai() {
    try {
        if (!modelsLoaded) {
            $('statusWajah').innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model AI...';
            await faceapi.nets.tinyFaceDetector.loadFromUri('/face-models');
            await faceapi.nets.faceLandmark68Net.loadFromUri('/face-models');
            await faceapi.nets.faceRecognitionNet.loadFromUri('/face-models');
            modelsLoaded = true;
        }

        $('statusWajah').innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Membuka kamera...';
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        $('videoWajah').srcObject = stream;

        const myLoop = ++loopId;
        $('videoWajah').onloadedmetadata = () => {
            $('canvasWajah').width  = $('videoWajah').videoWidth;
            $('canvasWajah').height = $('videoWajah').videoHeight;
            deteksi(myLoop);
        };
    } catch (err) {
        console.error(err);
        $('statusWajah').innerHTML = '<span class="text-danger">Error: ' + err.message + '</span>';
    }
}

async function deteksi(myLoop) {
    if (!stream || myLoop !== loopId) return;
    const ctx = $('canvasWajah').getContext('2d');

    try {
        const hasil = await faceapi.detectAllFaces($('videoWajah'), OPTS()).withFaceLandmarks();
        ctx.clearRect(0, 0, $('canvasWajah').width, $('canvasWajah').height);

        if (hasil.length === 1) {
            faceapi.draw.drawDetections($('canvasWajah'), hasil);
            $('statusWajah').innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Wajah terdeteksi! Klik Capture.</span>';
            if (!saving) $('btnCapture').disabled = false;
        } else {
            $('btnCapture').disabled = true;
            $('statusWajah').innerHTML = hasil.length === 0
                ? '<span class="text-warning">Arahkan wajah ke kamera...</span>'
                : '<span class="text-danger">Hanya satu wajah yang boleh terlihat!</span>';
        }
    } catch (e) { console.error(e); }

    setTimeout(() => deteksi(myLoop), 300);
}

$('btnCapture').addEventListener('click', async function () {
    if (saving) return;
    saving = true;
    this.disabled = true;
    this.innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Menyimpan...';

    try {
        const det = await faceapi.detectSingleFace($('videoWajah'), OPTS()).withFaceLandmarks().withFaceDescriptor();
        if (!det) throw new Error('Wajah tidak terdeteksi, coba lagi.');

        const res = await fetch(saveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ face_descriptor: JSON.stringify(Array.from(det.descriptor)) })
        });

        const text = await res.text();
        console.log('Status:', res.status, text);
        let data;
        try { data = JSON.parse(text); } catch (e) { throw new Error('Server membalas ' + res.status + ' (bukan JSON). Lihat Console.'); }
        if (!data.success) throw new Error(data.message || 'Gagal menyimpan');

        $('statusWajah').innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Wajah berhasil disimpan!</span>';
        stopKamera();
        setTimeout(() => location.reload(), 1200);
    } catch (err) {
        console.error(err);
        $('statusWajah').innerHTML = '<span class="text-danger">' + err.message + '</span>';
        this.innerHTML = BTN_LABEL;
        saving = false;
    }
});

function stopKamera() {
    loopId++;
    if (stream) stream.getTracks().forEach(t => t.stop());
    stream = null;
    saving = false;
    $('btnCapture').disabled = true;
    $('btnCapture').innerHTML = BTN_LABEL;
}
</script>
@endpush