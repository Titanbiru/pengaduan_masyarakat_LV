<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;

Route::get('/', function () {
    return view('auth.choose-login');
});

// Login
Route::get('/login/masyarakat', [AuthController::class, 'showLoginMasyarakat'])->name('login.masyarakat');
Route::post('/login/masyarakat', [AuthController::class, 'loginMasyarakat']);
Route::get('/login/petugas', [AuthController::class, 'showLoginPetugas'])->name('login.petugas');
Route::post('/login/petugas', [AuthController::class, 'loginPetugas'])->name('login.petugas');

// Registrasi
Route::get('/register/masyarakat', [AuthController::class, 'showRegisterMasyarakat'])->name('register.masyarakat');
Route::post('/register/masyarakat', [AuthController::class, 'registerMasyarakat'])->name('register.masyarakat');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard dengan middleware
Route::middleware(['auth:masyarakat', 'role:masyarakat'])->group(function () {
    Route::get('/dashboard/masyarakat', [PengaduanController::class, 'dashboardMasyarakat'])->name('masyarakat.dashboard');

    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'showMasyarakat'])->name('pengaduan.showMasyarakat');
    Route::get('/pengaduan/{id_pengaduan}/edit', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
});

Route::middleware(['auth:petugas', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [PengaduanController::class, 'dashboardAdmin'])->name('admin.dashboard');

    Route::get('/register/petugas', [AuthController::class, 'showRegisterPetugas'])->name('register.petugas');
    Route::post('/register/petugas', [AuthController::class, 'registerPetugas'])->name('register.petugas');
    Route::get('/dashboard/petugas', [PengaduanController::class, 'dashboardPetugas'])->name('petugas.dashboard')->middleware('auth:petugas'); // Petugas dashboard
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id_pengaduan}/detail', [PengaduanController::class, 'show'])->name('pengaduan.show'); // Diubah path untuk hindari konflik
    Route::post('/pengaduan/{id_pengaduan}/tanggapan', [PengaduanController::class, 'storeTanggapan'])->name('pengaduan.storeTanggapan');
    Route::get('/laporan', [PengaduanController::class, 'generateLaporan'])->name('laporan.generate');
    Route::patch('/pengaduan/{id_pengaduan}/verify', [PengaduanController::class, 'verify'])->name('pengaduan.verify');
    Route::patch('/pengaduan/{id_pengaduan}/validate', [PengaduanController::class, 'validatePengaduan'])->name('pengaduan.validate');
    Route::get('/generate-laporan', [PengaduanController::class, 'generateLaporan'])->name('generate.laporan')->middleware('auth:petugas');
});

Route::middleware(['auth:petugas', 'auth:admin'])->group(function () {
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
});

Route::middleware(['auth:petugas', 'role:petugas'])->group(function () {
    Route::get('/dashboard/petugas', [PengaduanController::class, 'dashboardPetugas'])->name('petugas.dashboard');
    
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id_pengaduan}/detail', [PengaduanController::class, 'show'])->name('pengaduan.show'); // Diubah path untuk hindari konflik
    Route::post('/pengaduan/{id_pengaduan}/tanggapan', [PengaduanController::class, 'storeTanggapan'])->name('pengaduan.storeTanggapan');
    Route::patch('/pengaduan/{id_pengaduan}/verify', [PengaduanController::class, 'verify'])->name('pengaduan.verify');
    Route::patch('/pengaduan/{id_pengaduan}/validate', [PengaduanController::class, 'validatePengaduan'])->name('pengaduan.validate');
});

