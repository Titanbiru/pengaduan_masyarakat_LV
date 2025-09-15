<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Selamat Datang, {{ Auth::guard('petugas')->user()->nama_petugas }}</h2>
    @if (isset($stats) && is_array($stats) && !empty($stats))
        <h2>Statistik Dashboard Admin</h2>
        <ul>
            <li>Total Pengaduan: {{ $stats['total_pengaduan'] }}</li>
            <li>Pengaduan Proses: {{ $stats['pengaduan_proses'] }}</li>
            <li>Pengaduan Selesai: {{ $stats['pengaduan_selesai'] }}</li>
            <li>Total Masyarakat: {{ $stats['total_masyarakat'] }}</li>
            <li>Total Petugas: {{ $stats['total_petugas'] }}</li>
        </ul>
    @else
        <p style="color: red; padding: 10px; border: 1px solid red;">Data statistik tidak tersedia.</p>
    @endif
    <a href="{{route('register.petugas')}}">Registrasi Petugas</a> <br>
    <a href="{{ route('pengaduan.index') }}">Lihat Pengaduan</a> <br>
    <a href="{{ route('generate.laporan') }}">Generate Laporan PDF</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>