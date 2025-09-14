<!DOCTYPE html>
<html>
<head>
    <title>Ajukan Pengaduan</title>
</head>
<body>
    <h2>Ajukan Pengaduan</h2>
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
    <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Isi Laporan</label>
            <textarea name="isi_laporan" required>{{ old('isi_laporan') }}</textarea>
        </div>
        <div>
            <label>Foto (Opsional)</label>
            <input type="file" name="foto" accept="image/*">
        </div>
        <button type="submit">Buat Pengaduan</button>
    </form>
    <a href="{{ route('masyarakat.dashboard') }}">Kembali</a>
</body>
</html>