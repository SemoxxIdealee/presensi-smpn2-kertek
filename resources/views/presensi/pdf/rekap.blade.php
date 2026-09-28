<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3, h4 { text-align: center; margin: 5px 0; }
        p { text-align: center; margin: 3px 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #1a5276; color: white; padding: 6px; text-align: left; }
        td { padding: 5px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f5f5f5; }
        .summary { margin: 10px 0; padding: 8px; background: #f0f0f0; border-radius: 4px; }
        .summary span { margin-right: 15px; }
    </style>
</head>
<body>
    <h3>SMPN 2 KERTEK</h3>
    <h4>{{ $judul }}</h4>
    <p>{{ $subtitle }}</p>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <span>Hadir: <strong>{{ $presensi->where('status','Hadir')->count() }}</strong></span>
        <span>Izin: <strong>{{ $presensi->where('status','Izin')->count() }}</strong></span>
        <span>Sakit: <strong>{{ $presensi->where('status','Sakit')->count() }}</strong></span>
        <span>Alpha: <strong>{{ $presensi->where('status','Alpha')->count() }}</strong></span>
        <span>Total: <strong>{{ $presensi->count() }}</strong></span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Mata Pelajaran</th>
                <th>Jam Scan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($presensi as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                <td>{{ $p->siswa->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $p->jadwal->mata_pelajaran ?? '-' }}</td>
                <td>{{ $p->jam_scan ?? '-' }}</td>
                <td>{{ $p->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>