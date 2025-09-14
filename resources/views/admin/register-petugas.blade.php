<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Petugas</title>
</head>
<body>
    <h2>Registrasi Petugas</h2>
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
    <form method="POST" action="{{ route('register.petugas') }}">
        @csrf
        <div>
            <label>Nama Petugas</label>
            <input type="text" name="nama_petugas" required>
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>NIK</label>
            <input type="text" name="nik" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div>
            <label>Telepon</label>
            <input type="text" name="telp" required>
        </div>
        <div>
            <label>Level</label>
            <select name="level" required>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
        </div>
        <button type="submit">Daftarkan</button>
    </form>

    <a href="{{route ('admin.dashboard')}}">kembali</a>
</body>
</html>