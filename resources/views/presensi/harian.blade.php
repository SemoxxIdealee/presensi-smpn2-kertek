@extends('layouts.app')

@section('page-title', 'Presensi Harian')

@push('styles')
<style>
    .video-wrapper { position:relative; border-radius:12px; overflow:hidden; background:#000; }
    #videoFace { width:100%; display:block; transform:scaleX(-1); }
    #canvasFace { position:absolute; top:0; left:0; width:100%; height:100%; transform:scaleX(-1); }
    .hasil-scan { border-radius:12px; padding:14px; margin-top:14px; display:none; }
    .hasil-scan.sukses { background:#e8f5e9; border:2px solid #4caf50; }
    .hasil-scan.gagal  { background:#ffebee; border:2px solid #f44336; }
    .row-siswa { padding:10px 15px; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; gap:10px; }
</style>
@endpush

@section('content')
@php $warna = ['Hadir'=>'#4caf50','Izin'=>'#2196f3','Sakit'=>'#ff9800','Alpha'=>'#f44336']; @endphp
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-person-bounding-box me-2"></i>Face ID — {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <div class="card-body">
                <div class="video-wrapper mb-3">
                    <video id="videoFace" autoplay muted playsinline></video>
                    <canvas id="canvasFace"></canvas>
                </div>
                <div id="statusFace" class="text-center mb-2 text-muted">Klik Mulai untuk mengaktifkan kamera</div>
                <div class="text-center">
                    <button id="btnMulai" class="btn btn-primary"><i class="bi bi-camera me-1"></i> Mulai Face ID</button>
                    <button id="btnStop" class="btn btn-secondary" style="display:none;"><i class="bi bi-stop-circle me-1"></i> Stop</button>
                </div>
                <div id="hasilScan" class="hasil-scan"><div id="hasilKonten"></div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-person-x me-2"></i>Belum Presensi <span id="jumlahBelum" class="badge bg-danger">0</span></span>
                <select id="pilihKelas" class="form-select form-select-sm" style="width:auto;">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ $kelasDefault == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="card-body p-0">
                <div id="listBelum" style="max-height:320px; overflow-y:auto;">
                    <div class="text-center text-muted py-3">Pilih kelas untuk melihat siswa yang belum presensi</div>
                </div>
            </div>
            @if(auth()->user()->isWalikelas() && auth()->user()->kelas_id)
            <div class="card-footer bg-white">
                <form action="{{ route('presensi.tutupHari') }}" method="POST"
                      onsubmit="return confirm('Siswa kelas Anda yang belum tercatat akan ditandai ALPHA. Lanjutkan?')">
                    @csrf
                    <button class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-lock me-1"></i> Tutup Presensi Hari Ini (sisanya Alpha)
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-check me-2"></i>Log Presensi Hari Ini</span>
                <span id="jumlahHadir" class="badge bg-success">{{ $hari->where('status','Hadir')->count() }} hadir</span>
            </div>
            <div class="card-body p-0">
                <div id="logPresensi" style="max-height:600px; overflow-y:auto;">
                    @forelse($hari as $log)
                    <div class="row-siswa">
                        @if($log->siswa->foto)
                            <img src="{{ asset('storage/'.$log->siswa->foto) }}" width="40" height="40" style="border-radius:50%;object-fit:cover;flex-shrink:0;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:#e0e0e0;flex-shrink:0;display:flex;align-items:center;justify-content:center;"><i class="bi bi-person"></i></div>
                        @endif
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:14px;">{{ $log->siswa->nama_lengkap }}</div>
                            <div style="font-size:12px;color:#888;">{{ $log->siswa->kelas->nama_kelas ?? '-' }}</div>
                        </div>
                        <div class="text-end" style="flex-shrink:0;">
                            <div style="font-size:12px;font-weight:600;color:{{ $warna[$log->status] ?? '#666' }};">{{ $log->status }}</div>
                            <div style="font-size:11px;color:#aaa;">{{ $log->jam_scan ? substr($log->jam_scan,0,5) : '-' }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4" id="emptyLog">
                        <i class="bi bi-inbox" style="font-size:30px;"></i><p class="mt-2">Belum ada presensi</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal input manual --}}
<div class="modal fade" id="modalManual" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Input Presensi Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 p-3 bg-light rounded">
                    <div id="mNama" class="fw-bold"></div>
                    <div id="mNisn" class="text-muted" style="font-size:13px;"></div>
                </div>
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <div class="row g-2 mb-3">
                    <div class="col-6"><button type="button" class="btn btn-outline-success w-100 btnStatus" data-status="Hadir">Hadir</button></div>
                    <div class="col-6"><button type="button" class="btn btn-outline-info w-100 btnStatus" data-status="Izin">Izin</button></div>
                    <div class="col-6"><button type="button" class="btn btn-outline-warning w-100 btnStatus" data-status="Sakit">Sakit</button></div>
                    <div class="col-6"><button type="button" class="btn btn-outline-danger w-100 btnStatus" data-status="Alpha">Alpha</button></div>
                </div>
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea id="mKet" class="form-control" rows="2" placeholder="Alasan / keterangan (opsional)"></textarea>
                <input type="hidden" id="mId"><input type="hidden" id="mStatus">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSimpanManual"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
const $ = id => document.getElementById(id);
const csrf = '{{ csrf_token() }}';
const WARNA = {Hadir:'#4caf50', Izin:'#2196f3', Sakit:'#ff9800', Alpha:'#f44336'};
let stream = null, running = false, modelsLoaded = false, busy = false, lastTime = 0;
let jumlahHadir = {{ $hari->where('status','Hadir')->count() }};

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const avatar = (foto, size) => foto
    ? `<img src="${esc(foto)}" width="${size}" height="${size}" style="border-radius:50%;object-fit:cover;flex-shrink:0;">`
    : `<div style="width:${size}px;height:${size}px;border-radius:50%;background:#e0e0e0;flex-shrink:0;display:flex;align-items:center;justify-content:center;"><i class="bi bi-person"></i></div>`;
const postJson = (url, body) => fetch(url, {
    method:'POST',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'},
    body: JSON.stringify(body)
}).then(r => r.json());

// ---------- Kamera ----------
$('btnMulai').addEventListener('click', async function () {
    try {
        if (!modelsLoaded) {
            $('statusFace').innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Memuat model AI...';
            await faceapi.nets.tinyFaceDetector.loadFromUri('/face-models');
            await faceapi.nets.faceLandmark68Net.loadFromUri('/face-models');
            await faceapi.nets.faceRecognitionNet.loadFromUri('/face-models');
            modelsLoaded = true;
        }
        stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'}});
        $('videoFace').srcObject = stream;
        $('videoFace').onloadedmetadata = () => {
            $('canvasFace').width = $('videoFace').videoWidth;
            $('canvasFace').height = $('videoFace').videoHeight;
            running = true; loop();
        };
        this.style.display = 'none'; $('btnStop').style.display = 'inline-block';
    } catch (e) {
        $('statusFace').innerHTML = '<span class="text-danger">' + esc(e.message) + '</span>';
    }
});

$('btnStop').addEventListener('click', function () {
    running = false;
    if (stream) stream.getTracks().forEach(t => t.stop());
    stream = null;
    this.style.display = 'none'; $('btnMulai').style.display = 'inline-block';
    $('statusFace').innerHTML = 'Kamera dihentikan.';
});

async function loop() {
    if (!running) return;
    const ctx = $('canvasFace').getContext('2d');
    try {
        const det = await faceapi
            .detectAllFaces($('videoFace'), new faceapi.TinyFaceDetectorOptions({inputSize:224, scoreThreshold:0.5}))
            .withFaceLandmarks().withFaceDescriptors();
        ctx.clearRect(0, 0, $('canvasFace').width, $('canvasFace').height);

        if (det.length === 1) {
            faceapi.draw.drawDetections($('canvasFace'), det);
            if (!busy && Date.now() - lastTime > 3000) {
                busy = true; lastTime = Date.now();
                $('statusFace').innerHTML = '<div class="spinner-border spinner-border-sm me-2"></div> Mencocokkan wajah...';
                const data = await postJson('{{ route("presensi.prosesHarian") }}',
                    {face_descriptor: JSON.stringify(Array.from(det[0].descriptor))});
                tampilkanHasil(data);
                if (data.success) { tambahLog(data.siswa); loadBelum(); }
                busy = false;
            }
        } else if (det.length === 0) {
            if (!busy) $('statusFace').innerHTML = '<span class="text-warning">Arahkan wajah ke kamera...</span>';
        } else {
            $('statusFace').innerHTML = '<span class="text-danger">Hanya satu wajah dalam satu waktu!</span>';
        }
    } catch (e) { busy = false; }
    setTimeout(loop, 300);
}

function tampilkanHasil(d) {
    $('hasilScan').style.display = 'block';
    $('hasilScan').className = 'hasil-scan ' + (d.success ? 'sukses' : 'gagal');
    $('hasilKonten').innerHTML = d.success
        ? `<div style="display:flex;align-items:center;gap:12px;">${avatar(d.siswa.foto, 60)}
             <div><div style="font-weight:700;font-size:16px;">${esc(d.siswa.nama)}</div>
             <div style="color:#666;font-size:13px;">${esc(d.siswa.kelas)}</div>
             <span class="badge bg-success mt-1">Hadir — ${esc(d.siswa.jam)}</span></div></div>`
        : `<div class="d-flex align-items-center gap-2"><i class="bi bi-x-circle-fill text-danger" style="font-size:24px;"></i>
           <span style="font-weight:600;color:#c62828;">${esc(d.message)}</span></div>`;
}

function tambahLog(s) {
    const empty = $('emptyLog'); if (empty) empty.remove();
    if (s.status === 'Hadir') { jumlahHadir++; $('jumlahHadir').innerText = jumlahHadir + ' hadir'; }
    const el = document.createElement('div');
    el.className = 'row-siswa';
    el.innerHTML = `${avatar(s.foto, 40)}
        <div style="flex:1;min-width:0;"><div style="font-weight:600;font-size:14px;">${esc(s.nama)}</div>
        <div style="font-size:12px;color:#888;">${esc(s.kelas)}</div></div>
        <div class="text-end" style="flex-shrink:0;"><div style="font-size:12px;font-weight:600;color:${WARNA[s.status]||'#666'};">${esc(s.status)}</div>
        <div style="font-size:11px;color:#aaa;">${esc(s.jam)}</div></div>`;
    $('logPresensi').prepend(el);
}

// ---------- Belum presensi + input manual ----------
async function loadBelum() {
    const kelasId = $('pilihKelas').value;
    if (!kelasId) return;
    const data = await fetch('{{ route("presensi.belumHarian") }}?kelas_id=' + kelasId).then(r => r.json());
    $('jumlahBelum').innerText = data.length;
    $('listBelum').innerHTML = data.length === 0
        ? '<div class="text-center text-success py-3"><i class="bi bi-check-circle me-1"></i>Semua siswa sudah tercatat</div>'
        : data.map(s => `<div class="row-siswa">${avatar(s.foto, 38)}
            <div style="flex:1;min-width:0;"><div style="font-weight:600;font-size:13px;">${esc(s.nama)}</div>
            <div style="font-size:11px;color:#888;">${esc(s.nisn)}</div></div>
            <button class="btn btn-sm btn-outline-primary btn-manual" data-id="${s.id}" data-nama="${esc(s.nama)}" data-nisn="${esc(s.nisn)}">
            <i class="bi bi-pencil"></i></button></div>`).join('');
}
$('pilihKelas').addEventListener('change', loadBelum);
if ($('pilihKelas').value) loadBelum();

$('listBelum').addEventListener('click', e => {
    const b = e.target.closest('.btn-manual'); if (!b) return;
    $('mId').value = b.dataset.id; $('mStatus').value = ''; $('mKet').value = '';
    $('mNama').innerText = b.dataset.nama; $('mNisn').innerText = 'NISN: ' + b.dataset.nisn;
    document.querySelectorAll('.btnStatus').forEach(x => x.classList.remove('active'));
    new bootstrap.Modal($('modalManual')).show();
});

document.querySelectorAll('.btnStatus').forEach(btn => btn.addEventListener('click', function () {
    document.querySelectorAll('.btnStatus').forEach(x => x.classList.remove('active'));
    this.classList.add('active'); $('mStatus').value = this.dataset.status;
}));

$('btnSimpanManual').addEventListener('click', async function () {
    if (!$('mStatus').value) { alert('Pilih status terlebih dahulu!'); return; }
    const d = await postJson('{{ route("presensi.manualHarian") }}',
        {siswa_id: $('mId').value, status: $('mStatus').value, keterangan: $('mKet').value});
    bootstrap.Modal.getInstance($('modalManual')).hide();
    if (d.success) { tambahLog(d.siswa); loadBelum(); }
});
</script>
@endpush