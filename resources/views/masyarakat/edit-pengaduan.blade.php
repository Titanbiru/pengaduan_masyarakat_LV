<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengaduan</title>
</head>
<body>
    <h2>Edit Pengaduan</h2>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('pengaduan.update', $pengaduan->id_pengaduan) }}" enctype="multipart/form-data">
        @method('PUT')
        @csrf
        <div>
            <label>Isi Laporan</label>
            <textarea name="isi_laporan" required>{{ $pengaduan->isi_laporan ?? '' }}</textarea>
        </div>
        <div>
            <label>Foto (Opsional, unggah untuk mengganti)</label>
            @if ($pengaduan->foto)
                <p>Foto Saat Ini: <img src="{{ asset('uploads/' . $pengaduan->foto) }}" alt="Foto Pengaduan" style="max-width: 200px;"></p>
            @else
                <p>Tidak ada foto</p>
            @endif
            <input type="file" name="foto" accept="image/*">
        </div>
        <button type="submit">Simpan Perubahan</button>
    </form>
    <a href="{{ route('masyarakat.dashboard') }}">Kembali</a>
</body>
</html>