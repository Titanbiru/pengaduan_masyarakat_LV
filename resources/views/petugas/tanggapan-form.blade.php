<!DOCTYPE html>
<html>
<head>
    <title>Form Tanggapan</title>
</head>
<body>
    <h2>Detail Pengaduan</h2>
    <p>Pelapor: {{ $pengaduan->masyarakat->nama }}</p>
    <p>Isi Laporan: {{ $pengaduan->isi_laporan }}</p>
    <p>Tanggal: {{ $pengaduan->tgl_pengaduan }}</p>
    <p>Status: {{ $pengaduan->status }}</p>
    @if ($pengaduan->foto)
        <p>Foto: <img src="{{ asset('uploads/' . $pengaduan->foto) }}" alt="Foto Pengaduan" style="max-width: 300px;"></p>
    @endif
    <h3>Tanggapan</h3>
    @if ($tanggapan)
        <p>{{ $tanggapan->tanggapan }}</p>
        <p>Tanggal: {{ $tanggapan->tgl_tanggapan }}</p>
    @else
        <p>Belum ada tanggapan</p>
    @endif
    <form method="POST" action="{{ route('pengaduan.storeTanggapan', $pengaduan->id_pengaduan) }}">
        @csrf
        <textarea name="tanggapan" placeholder="Masukkan tanggapan" required></textarea>
        <button type="submit">Kirim Tanggapan</button>
    </form>
    <a href="{{ route('pengaduan.index') }}">Kembali</a>
</body>
</html>