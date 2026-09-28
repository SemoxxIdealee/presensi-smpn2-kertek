@extends('layouts.app')

@section('page-title', 'Face ID Presensi')

@push('styles')
<style>
    #videoFace {
        width: 100%;
        border-radius: 12px;
        transform: scaleX(-1);
    }
    #canvasFace {
        position: absolute;
        top: 0; left: 0;
        transform: scaleX(-1);
    }
    .video-wrapper {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        background: #000;
    }
    .hasil-scan {
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
        display: none;
    }
    .hasil-scan.sukses { background:#e8f5e9; border:2px solid #4caf50; }
    .hasil-scan.gagal  { background:#ffebee; border:2px solid #f44336; }
</style>
@endpush

@section('content')
<div class="row">
    {{-- Kolom Kiri --}}
    <div class="col-md-6 mb-4">

        {{-- Pilih Jadwal --}}
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-calendar-check me-2"></i>Pilih Jadwal - {{ $hariIni }}
            </div>
            <div class="card-body">
                @if($jadwalHariIni->isEmpty())
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Tidak ada jadwal mengajar hari ini.
                    </div>
                @else
                    <select id="pilihJadwal" class="form-select">
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($jadwalHariIni as $j)
                            <option value="{{ $j->id }}">
                                {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                | {{ $j->mata_pelajaran }}
                                | {{ $j->kelas->nama_kelas ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        {{-- Kamera Face ID --}}
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-person-bounding-box me-2"></i>Face ID Presensi
            </div>
            <div class="card-body">
                <div class="video-wrapper mb-3">
                    <video id="videoFace" autoplay muted playsinline></video>
                    <canvas id="canvasFace"></canvas>
                </div>

                <div id="statusFace" class="text-center mb-2 text-muted">
                    Pilih jadwal untuk memulai
                </div>

                <div class="text-center">
                    <button id="btnMulaiFace" class="btn btn-primary" disabled>
                        <i class="bi bi-camera me-1"></i> Mulai Face ID
                    </button>
                    <button id="btnStopFace" class="btn btn-secondary" style="display:none;">
                        <i class="bi bi-stop-circle me-1"></i> Stop
                    </button>
                </div>

                <div id="hasilScan" class="hasil-scan">
                    <div id="hasilKonten"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Log --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-check me-2"></i>Log Presensi Hari Ini</span>
                <span id="jumlahHadir" class="badge bg-success">
                    {{ $logHariIni->where('status', 'Hadir')->count() }} hadir
                </span>
            </div>
            <div class="card-body p-0">
                <div id="logPresensi" style="max-height:600px; overflow-y:auto;">
                    @forelse($logHariIni as $log)
                    <div style="padding:10px 15px; border-bottom:1px solid #f0f0f0;
                                display:flex; align-items:center; gap:10px;">
                        @if($log->siswa->foto)
                            <img src="{{ asset('storage/' . $log->siswa->foto) }}"
                                 width="40" height="40"
                                 style="border-radius:50%; object-fit:cover; flex-shrink:0;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;
                                        background:#e0e0e0;flex-shrink:0;
                                        display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <div style="font-weight:600; font-size:14px;">
                                {{ $log->siswa->nama_lengkap }}
                            </div>
                            <div style="font-size:12px; color:#888;">
                                {{ $log->siswa->kelas->nama_kelas ?? '-' }}
                            </div>
                        </div>
                        <div class="text-end" style="flex-shrink:0;">
                            <div style="font-size:12px; font-weight:600; color:#4caf50;">
                                {{ $log->status }}
                            </div>
                            <div style="font-size:11px; color:#aaa;">{{ $log->jam_scan }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4" id="emptyLog">
                        <i class="bi bi-inbox" style="font-size:30px;"></i>
                        <p class="mt-2">Belum ada presensi</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
let stream        = null;
let isRunning     = false;
let modelsLoaded  = false;
let isProcessing  = false;
let jumlahHadir   = {{ $logHariIni->where('status', 'Hadir')->count() }};
let lastDetected  = '';
let lastDetectedTime = 0;

const videoEl    = document.getElementById('videoFace');
const canvasEl   = document.getElementById('canvasFace');
const statusEl   = document.getElementById('statusFace');
const hasilDiv   = document.getElementById('hasilScan');
const hasilKonten = document.getElementById('hasilKonten');

// Pilih jadwal
document.getElementById('pilihJadwal').addEventListener('change', function () {
    if (this.value) {
        document.getElementById('btnMulaiFace').disabled = false;
        statusEl.innerHTML = '<span class="text-info">Siap dimulai. Klik Mulai Face ID.</span>';
    } else {
        document.getElementById('btnMulaiFace').disabled = true;
        statusEl.innerHTML = 'Pilih jadwal untuk memulai';
    }
});

// Mulai Face ID
document.getElementById('btnMulaiFace').addEventListener('click', async function () {
    if (!modelsLoaded) {
        statusEl.innerHTML =
            '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model AI...';
        try {
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri('/face-models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/face-models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('/face-models'),
            ]);
            modelsLoaded = true;
        } catch (err) {
            statusEl.innerHTML = '<span class="text-danger">Gagal memuat model AI!</span>';
            return;
        }
    }

    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true });
        videoEl.srcObject = stream;

        videoEl.addEventListener('loadedmetadata', () => {
            canvasEl.width  = videoEl.videoWidth;
            canvasEl.height = videoEl.videoHeight;
            isRunning = true;
            jalankanDeteksi();
        });

        this.style.display = 'none';
        document.getElementById('btnStopFace').style.display = 'inline-block';

    } catch (err) {
        statusEl.innerHTML = '<span class="text-danger">Tidak bisa akses kamera!</span>';
    }
});

// Stop
document.getElementById('btnStopFace').addEventListener('click', function () {
    stopKamera();
    this.style.display = 'none';
    document.getElementById('btnMulaiFace').style.display = 'inline-block';
    statusEl.innerHTML = '<span class="text-info">Kamera dihentikan.</span>';
});

async function jalankanDeteksi() {
    const ctx = canvasEl.getContext('2d');

    const loop = async () => {
        if (!isRunning) return;

        const detections = await faceapi
            .detectAllFaces(videoEl, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks()
            .withFaceDescriptors();

        ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);

        if (detections.length === 1) {
            faceapi.draw.drawDetections(canvasEl, detections);

            const now = Date.now();
            // Proses setiap 3 detik
            if (!isProcessing && (now - lastDetectedTime) > 3000) {
                isProcessing = true;
                lastDetectedTime = now;

                statusEl.innerHTML =
                    '<div class="spinner-border spinner-border-sm me-2"></div> Mencocokkan wajah...';

                const descriptor = Array.from(detections[0].descriptor);
                await kirimWajah(descriptor);
                isProcessing = false;
            } else if (!isProcessing) {
                statusEl.innerHTML =
                    '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Wajah terdeteksi!</span>';
            }

        } else if (detections.length === 0) {
            statusEl.innerHTML =
                '<span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Arahkan wajah ke kamera...</span>';
        } else {
            statusEl.innerHTML =
                '<span class="text-danger">Terlalu banyak wajah!</span>';
        }

        requestAnimationFrame(loop);
    };

    loop();
}

async function kirimWajah(descriptor) {
    const jadwalId = document.getElementById('pilihJadwal').value;

    const res  = await fetch('{{ route("presensi.prosesWajah") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            jadwal_id:       jadwalId,
            face_descriptor: JSON.stringify(descriptor)
        })
    });

    const data = await res.json();
    tampilkanHasil(data);
    if (data.success) tambahLog(data.siswa);
}

function tampilkanHasil(data) {
    hasilDiv.style.display = 'block';
    hasilDiv.className     = 'hasil-scan ' + (data.success ? 'sukses' : 'gagal');

    if (data.success) {
        const s = data.siswa;
        hasilKonten.innerHTML = `
            <div style="display:flex; align-items:center; gap:12px;">
                ${s.foto
                    ? `<img src="${s.foto}" width="60" height="60"
                            style="border-radius:50%; object-fit:cover; border:3px solid #4caf50;">`
                    : `<div style="width:60px;height:60px;border-radius:50%;background:#e0e0e0;
                                   display:flex;align-items:center;justify-content:center;">
                           <i class="bi bi-person" style="font-size:24px;color:#999;"></i>
                       </div>`
                }
                <div>
                    <div style="font-weight:700; font-size:16px;">${s.nama}</div>
                    <div style="color:#666; font-size:13px;">${s.kelas}</div>
                    <span class="badge bg-success mt-1">
                        <i class="bi bi-check-circle me-1"></i>Hadir - ${s.jam}
                    </span>
                </div>
            </div>`;
    } else {
        hasilKonten.innerHTML = `
            <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-x-circle-fill text-danger" style="font-size:24px;"></i>
                <span style="font-weight:600; color:#c62828;">${data.message}</span>
            </div>`;
    }
}

function tambahLog(siswa) {
    jumlahHadir++;
    document.getElementById('jumlahHadir').innerText = jumlahHadir + ' hadir';

    const emptyLog = document.getElementById('emptyLog');
    if (emptyLog) emptyLog.style.display = 'none';

    const log  = document.getElementById('logPresensi');
    const item = document.createElement('div');
    item.style.cssText = 'padding:10px 15px; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; gap:10px;';
    item.innerHTML = `
        ${siswa.foto
            ? `<img src="${siswa.foto}" width="40" height="40"
                    style="border-radius:50%; object-fit:cover; flex-shrink:0;">`
            : `<div style="width:40px;height:40px;border-radius:50%;background:#e0e0e0;flex-shrink:0;
                           display:flex;align-items:center;justify-content:center;">
                   <i class="bi bi-person"></i>
               </div>`
        }
        <div style="flex:1; min-width:0;">
            <div style="font-weight:600; font-size:14px;">${siswa.nama}</div>
            <div style="font-size:12px; color:#888;">${siswa.kelas}</div>
        </div>
        <span style="font-size:12px; color:#4caf50; font-weight:600; flex-shrink:0;">
            ${siswa.jam}
        </span>
    `;
    log.insertBefore(item, log.firstChild);
}

function stopKamera() {
    isRunning = false;
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
}
</script>
@endpush