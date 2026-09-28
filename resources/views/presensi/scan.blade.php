@extends('layouts.app')

@section('page-title', 'Scan Presensi')

@push('styles')
<style>
    #reader { width:100%; border-radius:12px; overflow:hidden; }
    #reader video { border-radius:12px; }
    #reader__scan_region { border-radius:12px; overflow:hidden; }
    #reader__dashboard_section_csr button {
        background: #1565C0 !important;
        color: white !important;
        border-radius: 8px !important;
        padding: 8px 20px !important;
        border: none !important;
        margin-top: 10px !important;
    }
    #reader__dashboard_section_swaplink { display:none !important; }
    .hasil-scan {
        border-radius:12px; padding:15px;
        margin-top:15px; display:none;
    }
    .hasil-scan.sukses { background:#e8f5e9; border:2px solid #4caf50; }
    .hasil-scan.gagal  { background:#ffebee; border:2px solid #f44336; }
    .siswa-card { display:flex; align-items:center; gap:15px; }
    .siswa-foto {
        width:70px; height:70px; border-radius:50%;
        object-fit:cover; border:3px solid #4caf50;
        flex-shrink: 0;
    }
    .siswa-foto-placeholder {
        width:70px; height:70px; border-radius:50%;
        background:#e0e0e0; display:flex;
        align-items:center; justify-content:center;
        border:3px solid #4caf50;
        flex-shrink: 0;
    }
    .siswa-item {
        padding:10px 15px;
        border-bottom:1px solid #f0f0f0;
        display:flex; align-items:center; gap:10px;
        transition: background 0.2s;
    }
    .siswa-item:hover { background:#f9f9f9; }

    /* Mobile optimizations */
    @media (max-width: 768px) {
        .col-scan-left { margin-bottom: 16px; }
        .siswa-card { gap: 10px; }
        .siswa-foto, .siswa-foto-placeholder {
            width: 50px; height: 50px;
        }
    }
</style>
@endpush

@section('content')
<div class="row">
    {{-- Kolom Kiri --}}
    <div class="col-md-6 col-scan-left">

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

        {{-- Kamera --}}
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-qr-code-scan me-2"></i>Kamera Scan QR Code
            </div>
            <div class="card-body">
                <div id="reader"></div>
                <div class="text-center mt-2">
                    <button id="btnMulaiScan" class="btn btn-primary">
                        <i class="bi bi-camera me-1"></i> Mulai Scan
                    </button>
                    <button id="btnStopScan" class="btn btn-secondary" style="display:none;">
                        <i class="bi bi-stop-circle me-1"></i> Stop Scan
                    </button>
                </div>
                <div id="hasilScan" class="hasil-scan">
                    <div id="hasilKonten"></div>
                </div>
            </div>
        </div>

        {{-- Daftar Belum Presensi --}}
        <div class="card" id="cardBelumPresensi" style="display:none;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-x me-2"></i>Belum Presensi</span>
                <span id="jumlahBelum" class="badge bg-danger">0</span>
            </div>
            <div class="card-body p-0">
                <div id="listBelumPresensi" style="max-height:300px; overflow-y:auto;">
                    <div class="text-center text-muted py-3" id="loadingBelum" style="display:none;">
                        <div class="spinner-border spinner-border-sm"></div> Memuat...
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Log --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-check me-2"></i>Log Presensi Hari Ini</span>
                <span id="jumlahHadir" class="badge bg-success">0 hadir</span>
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
                            <div style="font-weight:600; font-size:14px;
                                        white-space:nowrap; overflow:hidden;
                                        text-overflow:ellipsis;">
                                {{ $log->siswa->nama_lengkap }}
                            </div>
                            <div style="font-size:12px; color:#888;">
                                {{ $log->siswa->kelas->nama_kelas ?? '-' }}
                            </div>
                        </div>
                        <div class="text-end" style="flex-shrink:0;">
                            <div style="font-size:12px; font-weight:600;
                                @if($log->status == 'Hadir') color:#4caf50;
                                @elseif($log->status == 'Sakit') color:#ff9800;
                                @elseif($log->status == 'Izin') color:#2196f3;
                                @else color:#f44336; @endif">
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

{{-- Modal Input Manual --}}
<div class="modal fade" id="modalManual" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Input Presensi Manual
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded">
                    <div id="modalFoto"></div>
                    <div>
                        <div id="modalNama" class="fw-bold"></div>
                        <div id="modalNisn" class="text-muted" style="font-size:13px;"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Status <span class="text-danger">*</span>
                    </label>
                    <div class="d-flex gap-2">
                        <button type="button"
                                class="btn btn-outline-info flex-fill btnStatus"
                                data-status="Izin">
                            <i class="bi bi-journal-check me-1"></i> Izin
                        </button>
                        <button type="button"
                                class="btn btn-outline-warning flex-fill btnStatus"
                                data-status="Sakit">
                            <i class="bi bi-thermometer me-1"></i> Sakit
                        </button>
                        <button type="button"
                                class="btn btn-outline-danger flex-fill btnStatus"
                                data-status="Alpha">
                            <i class="bi bi-x-circle me-1"></i> Alpha
                        </button>
                    </div>
                    <input type="hidden" id="inputStatus">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea id="inputKeterangan" class="form-control" rows="2"
                              placeholder="Keterangan tambahan (opsional)"></textarea>
                </div>
                <input type="hidden" id="inputSiswaId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSimpanManual">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let html5QrCode  = null;
let isScanning   = false;
let lastScan     = '';
let jumlahHadir  = {{ $logHariIni->where('status', 'Hadir')->count() }};
document.getElementById('jumlahHadir').innerText = jumlahHadir + ' hadir';
let currentJadwalId = '';

const btnMulai    = document.getElementById('btnMulaiScan');
const btnStop     = document.getElementById('btnStopScan');
const hasilDiv    = document.getElementById('hasilScan');
const hasilKonten = document.getElementById('hasilKonten');

document.getElementById('pilihJadwal').addEventListener('change', function () {
    currentJadwalId = this.value;
    if (currentJadwalId) {
        loadBelumPresensi();
        document.getElementById('cardBelumPresensi').style.display = 'block';
    } else {
        document.getElementById('cardBelumPresensi').style.display = 'none';
    }
});

function loadBelumPresensi() {
    const loading = document.getElementById('loadingBelum');
    const list    = document.getElementById('listBelumPresensi');
    loading.style.display = 'block';

    fetch('{{ route("presensi.belum") }}?jadwal_id=' + currentJadwalId)
        .then(res => res.json())
        .then(data => {
            loading.style.display = 'none';
            document.getElementById('jumlahBelum').innerText = data.length;
            list.innerHTML = '';

            if (data.length === 0) {
                list.innerHTML = '<div class="text-center text-success py-3"><i class="bi bi-check-circle me-1"></i>Semua siswa sudah presensi!</div>';
                return;
            }

            data.forEach(siswa => {
                const item = document.createElement('div');
                item.className = 'siswa-item';
                item.id        = 'siswa-belum-' + siswa.id;
                item.innerHTML = `
                    ${siswa.foto
                        ? `<img src="${siswa.foto}" width="38" height="38"
                                style="border-radius:50%; object-fit:cover; flex-shrink:0;">`
                        : `<div style="width:38px;height:38px;border-radius:50%;background:#e0e0e0;
                                       display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                               <i class="bi bi-person" style="color:#999;"></i>
                           </div>`
                    }
                    <div style="flex:1; min-width:0;">
                        <div style="font-weight:600; font-size:13px; white-space:nowrap;
                                    overflow:hidden; text-overflow:ellipsis;">${siswa.nama}</div>
                        <div style="font-size:11px; color:#888;">${siswa.nisn}</div>
                    </div>
                    <button class="btn btn-sm btn-outline-warning"
                            onclick="bukaModalManual(${siswa.id}, '${siswa.nama}', '${siswa.nisn}', '${siswa.foto ?? ''}')">
                        <i class="bi bi-pencil"></i>
                    </button>
                `;
                list.appendChild(item);
            });
        });
}

function bukaModalManual(id, nama, nisn, foto) {
    document.getElementById('inputSiswaId').value    = id;
    document.getElementById('modalNama').innerText   = nama;
    document.getElementById('modalNisn').innerText   = 'NISN: ' + nisn;
    document.getElementById('inputStatus').value     = '';
    document.getElementById('inputKeterangan').value = '';

    document.querySelectorAll('.btnStatus').forEach(b => b.classList.remove('active'));

    const fotoEl = document.getElementById('modalFoto');
    fotoEl.innerHTML = foto
        ? `<img src="${foto}" width="50" height="50"
                style="border-radius:50%; object-fit:cover; border:2px solid #dee2e6;">`
        : `<div style="width:50px;height:50px;border-radius:50%;background:#e0e0e0;
                       display:flex;align-items:center;justify-content:center;">
               <i class="bi bi-person" style="color:#999; font-size:22px;"></i>
           </div>`;

    new bootstrap.Modal(document.getElementById('modalManual')).show();
}

document.querySelectorAll('.btnStatus').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.btnStatus').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('inputStatus').value = this.dataset.status;
    });
});

document.getElementById('btnSimpanManual').addEventListener('click', function () {
    const siswaId    = document.getElementById('inputSiswaId').value;
    const status     = document.getElementById('inputStatus').value;
    const keterangan = document.getElementById('inputKeterangan').value;

    if (!status) {
        alert('Pilih status terlebih dahulu!');
        return;
    }

    fetch('{{ route("presensi.manual") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            siswa_id:   siswaId,
            jadwal_id:  currentJadwalId,
            status:     status,
            keterangan: keterangan,
        })
    })
    .then(res => res.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('modalManual')).hide();

        if (data.success) {
            const elBelum = document.getElementById('siswa-belum-' + data.siswa_id);
            if (elBelum) elBelum.remove();

            const jumlahBelum = document.getElementById('jumlahBelum');
            jumlahBelum.innerText = Math.max(0, parseInt(jumlahBelum.innerText) - 1);

            tampilkanHasil({ success: true, siswa: {
                nama: data.message, nisn: '', kelas: '', foto: null, jam: ''
            }});
        } else {
            alert(data.message);
        }
    });
});

btnMulai.addEventListener('click', function () {
    const jadwalId = document.getElementById('pilihJadwal').value;
    if (!jadwalId) {
        alert('Pilih jadwal terlebih dahulu!');
        return;
    }

    html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 30,
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                let minEdge   = Math.min(viewfinderWidth, viewfinderHeight);
                let qrboxSize = Math.floor(minEdge * 0.8);
                return { width: qrboxSize, height: qrboxSize };
            },
            aspectRatio: 1.0,
            disableFlip: false,
            experimentalFeatures: { useBarCodeDetectorIfSupported: true }
        },
        onScanSuccess,
        onScanError
    ).then(() => {
        isScanning             = true;
        btnMulai.style.display = 'none';
        btnStop.style.display  = 'inline-block';
    });
});

btnStop.addEventListener('click', stopScan);

function stopScan() {
    if (html5QrCode && isScanning) {
        html5QrCode.stop().then(() => {
            isScanning             = false;
            btnMulai.style.display = 'inline-block';
            btnStop.style.display  = 'none';
        });
    }
}

function onScanSuccess(decodedText) {
    if (decodedText === lastScan) return;
    lastScan = decodedText;

    const jadwalId = document.getElementById('pilihJadwal').value;

    fetch('{{ route("presensi.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ nisn: decodedText, jadwal_id: jadwalId })
    })
    .then(res => res.json())
    .then(data => {
        tampilkanHasil(data);
        if (data.success) {
            tambahLog(data.siswa);
            loadBelumPresensi();
        }
        setTimeout(() => { lastScan = ''; }, 3000);
    });
}

function onScanError(error) {}

function tampilkanHasil(data) {
    hasilDiv.style.display = 'block';
    hasilDiv.className     = 'hasil-scan ' + (data.success ? 'sukses' : 'gagal');

    if (data.success) {
        const s = data.siswa;
        hasilKonten.innerHTML = `
            <div class="siswa-card">
                ${s.foto
                    ? `<img src="${s.foto}" class="siswa-foto">`
                    : `<div class="siswa-foto-placeholder">
                           <i class="bi bi-person" style="font-size:28px; color:#999;"></i>
                       </div>`
                }
                <div>
                    <div style="font-weight:700; font-size:16px;">${s.nama}</div>
                    ${s.nisn ? `<div style="color:#666; font-size:13px;">NISN: ${s.nisn} | ${s.kelas}</div>` : ''}
                    <div class="mt-1">
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>Berhasil dicatat!
                        </span>
                    </div>
                </div>
            </div>`;
    } else {
        hasilKonten.innerHTML = `
            <div class="d-flex align-items-center gap-2">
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
            <div style="font-weight:600; font-size:14px; white-space:nowrap;
                        overflow:hidden; text-overflow:ellipsis;">${siswa.nama}</div>
            <div style="font-size:12px; color:#888;">${siswa.kelas}</div>
        </div>
        <span style="font-size:12px; color:#4caf50; font-weight:600; flex-shrink:0;">${siswa.jam}</span>
    `;

    log.insertBefore(item, log.firstChild);
}
</script>
@endpush