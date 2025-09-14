<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengaduan</title>
</head>
<body>
    <h2>Detail Pengaduan</h2>
    <p>Pelapor: {{ $pengaduan->masyarakat->nama }}</p>
    <p>Isi Laporan: {{ $pengaduan->isi_laporan }}</p>
    <p>Tanggal: {{ $pengaduan->tgl_pengaduan }}</p>
    <p>Status: {{ $pengaduan->status }}</p>
    @if ($pengaduan->foto)
        <p>Foto: <img src="{{ asset('uploas'.$pengaduan->foto) }}" alt="Foto Pengaduan" style="max-width: 300px;"></p>
    @else
        <p>Tidak ada foto</p>
    @endif
    @if ($pengaduan->tanggapan)
        <h3>Tanggapan Petugas</h3>
        <p>{{ $pengaduan->tanggapan->tanggapan }}</p>
        <p>Tanggal Tanggapan: {{ $pengaduan->tanggapan->tgl_tanggapan }}</p>
    @else
        <p>Belum ada tanggapan</p>
    @endif
    <a href="{{ route('masyarakat.dashboard') }}">Kembali</a>
</body>
</html>