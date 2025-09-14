<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Masyarakat;
use App\Models\Petugas;


class AuthController extends Controller
{
    // Login Masyarakat
    public function showLoginMasyarakat()
    {
        return view('auth.login-masyarakat');
    }

    public function loginMasyarakat(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('masyarakat')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('masyarakat.dashboard')->with('success', 'Login berhasil.');
        }

        return back()->withErrors(['password' => 'Nikname or password is incorrect'])->withInput();
    }

    // Login Petugas
    public function showLoginPetugas()
    {
        return view('auth.login-petugas');
    }

    public function loginPetugas(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('petugas')->attempt($credentials)) {
            $user = Auth::guard('petugas')->user();
            
            if ($user->level === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('petugas.dashboard'); // Pastikan rute ini ada
        }

        return back()->withErrors(['username' => 'Invalid credentials']);
    }

    // Registrasi Masyarakat
    public function showRegisterMasyarakat()
    {
        return view('auth.register-masyarakat');
    }

    public function registerMasyarakat(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|size:16|unique:tb_masyarakat,nik',
            'nama' => 'required|string|max:50',
            'username' => 'required|string|max:25|unique:tb_masyarakat,username',
            'password' => 'required|string|min:8|confirmed',
            'telp' => 'required|string|max:13',
        ]);

        Masyarakat::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'telp' => $request->telp,
        ]);

        Auth::guard('masyarakat')->attempt($request->only('username', 'password'));
        return redirect()->route('masyarakat.dashboard');
    }

        public function showRegisterPetugas()
    {
        return view('admin.register-petugas');
    }

    public function registerPetugas(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|size:16|unique:tb_petugas,nik',
            'nama_petugas' => 'required|string|max:25',
            'username' => 'required|string|max:25|unique:tb_petugas,username',
            'password' => 'required|string|min:8|confirmed',
            'telp' => 'required|string|max:13',
            'level' => 'required|in:admin,petugas',
        ]);

        Petugas::create([   
            'nik' => $request->nik,
            'nama_petugas' => $request->nama_petugas,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'telp' => $request->telp,
            'level' => $request->level,
    ]);

        return redirect()->route('admin.dashboard')->with('success', 'Petugas berhasil didaftarkan.');
    }

    // Logout
    public function logout(Request $request)
    {
        if (Auth::guard('masyarakat')->check()) {
            Auth::guard('masyarakat')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login.masyarakat')->with('success', 'Anda telah logout');
        } elseif (Auth::guard('petugas')->check()) {
            Auth::guard('petugas')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login.petugas')->with('success', 'Anda telah logout');
        } else {
            // Fallback jika tidak ada guard aktif
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login.masyarakat')->with('success', 'Anda telah logout');
        }
    }
}