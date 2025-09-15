<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengaduan</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Laporan Pengaduan Masyarakat</h1>
    <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        <tr>
            <th>ID Pengaduan</th>
            <th>Nama Masyarakat</th>
            <th>Isi Laporan</th>
            <th>Status</th>
            <th>Tanggapan</th>
            <th>Petugas</th>
            <th>Tanggal Pengaduan</th>
        </tr>
        @foreach ($pengaduan as $p)
            <tr>
                <td>{{ $p->id_pengaduan }}</td>
                <td>{{ $p->masyarakat->nama ?? 'Tidak diketahui' }}</td>
                <td>{{ $p->isi_laporan }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->tanggapan->tanggapan ?? 'Belum ada tanggapan' }}</td>
                <td>{{ $p->tanggapan->petugas->nama_petugas ?? 'Tidak diketahui' }}</td>
                <td>{{ $p->tgl_pengaduan }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>