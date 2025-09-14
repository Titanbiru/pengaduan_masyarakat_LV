<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
</head>
<body>
    <h2>Selamat Datang, {{ Auth::guard('petugas')->user()->nama_petugas }}</h2>
    <a href="{{ route('pengaduan.index') }}">Lihat Pengaduan</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>