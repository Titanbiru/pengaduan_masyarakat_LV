<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Masyarakat</title>
</head>
<body>
    <h2>Registrasi Masyarakat</h2>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('register.masyarakat') }}">
        @csrf
        <div>
            <label>NIK</label>
            <input type="text" name="nik" required>
        </div>
        <div>
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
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
        <button type="submit">Register</button>
    </form>
    <a href="{{ route('login.masyarakat') }}">Login</a>
</body>
</html>