<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ElearningController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\GuestController;

// ================= HALAMAN DEPAN PUBLIK (GUEST) =================
Route::get('/', [GuestController::class, 'landing'])->name('guest.landing');

// ================= AUTENTIKASI (GUEST ONLY) =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ================= AREA TERAUTENTIKASI =================
Route::middleware(['auth', 'secure.session'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])
        ->middleware('role:admin,super_admin,dosen')->name('pengumuman.store');

    // MAHASISWA
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
        Route::get('/nilai', [NilaiController::class, 'mahasiswaView'])->name('nilai.mahasiswa');

        Route::get('/elearning', [ElearningController::class, 'index'])->name('elearning.index');
        Route::get('/elearning/{krs}', [ElearningController::class, 'show'])->name('elearning.matakuliah');
        Route::post('/elearning/kumpul/{tugas}', [ElearningController::class, 'kumpul'])->name('elearning.kumpul');

        Route::get('/kuis/{kuis}/kerjakan', [KuisController::class, 'kerjakan'])->name('kuis.kerjakan');
        Route::post('/kuis/{kuis}/submit', [KuisController::class, 'submit'])->name('kuis.submit');
        Route::get('/kuis/{kuis}/hasil', [KuisController::class, 'hasil'])->name('kuis.hasil');
    });

    Route::get('/elearning/materi/{materi}/download', [ElearningController::class, 'downloadMateri'])
        ->name('elearning.materi.download');

    // DOSEN
    Route::middleware('role:dosen')->group(function () {
        Route::get('/dosen/materi', [ElearningController::class, 'dosenMateri'])->name('dosen.materi');
        Route::post('/dosen/materi', [ElearningController::class, 'uploadMateri'])->name('dosen.materi.store');
        Route::post('/dosen/tugas', [ElearningController::class, 'storeTugas'])->name('dosen.tugas.store');
        Route::post('/dosen/pengumpulan/{pengumpulan}/nilai', [ElearningController::class, 'nilaiPengumpulan'])->name('dosen.pengumpulan.nilai');
        Route::post('/dosen/presensi/{krs}', [ElearningController::class, 'simpanPresensi'])->name('elearning.presensi');
        Route::get('/dosen/nilai', [NilaiController::class, 'dosenIndex'])->name('dosen.nilai');
        Route::post('/dosen/nilai/{krs}', [NilaiController::class, 'update'])->name('dosen.nilai.update');

        Route::get('/dosen/kuis', [KuisController::class, 'dosenIndex'])->name('dosen.kuis');
        Route::post('/dosen/kuis', [KuisController::class, 'storeKuis'])->name('dosen.kuis.store');
        Route::post('/dosen/kuis/{kuis}/soal', [KuisController::class, 'storeSoal'])->name('dosen.kuis.soal');
    });

    // ADMIN & SUPER ADMIN
    Route::middleware('role:admin,super_admin,pimpinan')->group(function () {
        Route::get('/admin/log', [AdminController::class, 'auditLog'])->name('admin.log');
        Route::get('/admin/ukt', [AdminController::class, 'uktIndex'])->name('admin.ukt');
        Route::post('/admin/ukt/{id}/verifikasi', [AdminController::class, 'verifikasiUkt'])->name('admin.ukt.verifikasi');
        Route::post('/admin/toggle-nilai', [AdminController::class, 'toggleNilai'])->name('admin.toggle.nilai');
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('/superadmin/users', [AdminController::class, 'usersIndex'])->name('superadmin.users');
        Route::post('/superadmin/users/{id}/toggle', [AdminController::class, 'toggleUser'])->name('superadmin.users.toggle');
    });
});