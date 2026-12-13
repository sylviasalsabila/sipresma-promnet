<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PrestasiController;
use App\Models\Lomba;
use App\Models\Kategori;

// Halaman Publik (Guest)
Route::get('/', function () {
    $lombas = Lomba::with('kategori')->latest()->get();
    $kategoris = Kategori::all();
    return view('welcome', compact('lombas', 'kategoris'));
})->name('home');

// Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard per Peran (Dilindungi middleware auth)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/dosen/dashboard', fn() => view('dosen.dashboard'))->name('dosen.dashboard');
    Route::get('/mahasiswa/dashboard', fn() => view('mahasiswa.dashboard'))->name('mahasiswa.dashboard');
    Route::get('/katalog-lomba', function () {
        $lombas = Lomba::with('kategori')->latest()->get();
        return view('katalog.index', compact('lombas'));
    })->name('katalog.index');

    Route::resource('lomba', LombaController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('dosen-data', DosenController::class);
    Route::resource('pengajuan', PengajuanController::class);
    Route::resource('prestasi', PrestasiController::class);
});