<!DOCTYPE html>
<html>
<head>
    <title>Login Petugas</title>
</head>
<body>
    <h2>Login Petugas</h2>
    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div> 
    @endif    
    <form method="POST" action="{{ route('login.petugas') }}">
        @csrf
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
</body>
</html>