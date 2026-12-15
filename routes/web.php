
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PrestasiController;

use App\Models\Lomba;
use App\Models\Kategori;
use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\Prestasi;


// Guest
Route::get('/', function () {
    $lombas = Lomba::with('kategori')->latest()->get();
    $kategoris = Kategori::all();

    return view('welcome', compact('lombas', 'kategoris'));
})->name('home');


// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        $totalLombaCount = Lomba::count();
        $totalKategoriCount = Kategori::count();

        $sertifikatPerluVerifikasiCount = Prestasi::where(function ($q) {
            $q->where(function ($q2) {
                $q2->whereNotNull('file_sertifikat')
                    ->where('file_sertifikat', '!=', '');
            })->orWhere(function ($q2) {
                $q2->whereNotNull('nomor_sertifikat')
                    ->where('nomor_sertifikat', '!=', '');
            });
        })
        ->whereIn(DB::raw('LOWER(TRIM(COALESCE(status_verifikasi, "")))'), [
            'pending',
            'menunggu',
            'menunggu verifikasi',
            'menunggu_verifikasi',
        ])
        ->count();

        return view('admin.dashboard', compact(
            'totalLombaCount',
            'totalKategoriCount',
            'sertifikatPerluVerifikasiCount'
        ));
    })->name('admin.dashboard');

    Route::resource('lomba', LombaController::class);
    Route::resource('kategori', KategoriController::class);

    Route::resource('dosen-data', DosenController::class)->except(['index']);
});


// Dashboard Dosen
Route::middleware(['auth', 'role:dosen'])->group(function () {

    Route::get('/dosen/dashboard', function () {
        $user = auth()->user();

        $dosen = Dosen::where('nama_dosen', $user->name)->first();

        $pengajuanQuery = Pengajuan::query();

        if ($dosen) {
            $pengajuanQuery->where(function ($q) use ($dosen, $user) {
                $q->where('dosen_id', $dosen->id)
                    ->orWhere('dosen_id', $user->id);
            });
        } else {
            $pengajuanQuery->where('dosen_id', $user->id);
        }

        $semuaPengajuan = $pengajuanQuery
            ->with(['user', 'lomba'])
            ->get();

        $jumlahPengajuanMasuk = $semuaPengajuan->filter(function ($item) {
            $status = strtolower(trim((string) ($item->status_acc ?? '')));

            return in_array($status, [
                'menunggu',
                'pending',
                'diajukan',
                'baru'
            ]);
        })->count();

        $timBimbinganAktif = $semuaPengajuan->filter(function ($item) {
            $status = strtolower(trim((string) ($item->status_acc ?? '')));

            return in_array($status, [
                'disetujui',
                'diterima',
                'aktif',
                'approved',
                'menunggu_selesai'
            ]);
        })->count();

        $kuotaDasar = $dosen->kuota_bimbingan ?? 5;
        $kuotaTersedia = max(0, $kuotaDasar - $timBimbinganAktif);

        $pengajuanTerbaru = (clone $pengajuanQuery)
            ->with(['user', 'lomba'])
            ->latest()
            ->take(5)
            ->get();

        return view('dosen.dashboard', compact(
            'dosen',
            'jumlahPengajuanMasuk',
            'timBimbinganAktif',
            'kuotaTersedia',
            'pengajuanTerbaru'
        ));
    })->name('dosen.dashboard');
});


// Dashboard Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/mahasiswa/dashboard', function () {
        $user = auth()->user();

        $pengajuanTerakhir = Pengajuan::with(['dosen', 'lomba'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        $statusRaw = strtolower(trim(
            (string) ($pengajuanTerakhir->status_acc ?? '')
        ));

        $statusPengajuanLabel = match ($statusRaw) {
            'menunggu', 'pending', 'diajukan', 'baru' => 'Menunggu ACC',
            'disetujui', 'diterima', 'aktif', 'approved' => 'Disetujui',
            'menunggu_selesai' => 'Menunggu ACC Selesai',
            'selesai' => 'Selesai Bimbingan',
            'ditolak', 'rejected' => 'Ditolak',
            default => $pengajuanTerakhir
                ? ucfirst($statusRaw)
                : 'Belum Mengajukan',
        };

        $lombaAktifCount = Lomba::where('status', 'aktif')->count();

        $sertifikatTerverifikasiCount = Prestasi::whereHas(
            'pengajuan',
            function ($q) use ($user) {
                $q->where('user_id', $user->id);
            }
        )
        ->where(function ($q) {
            $q->where(function ($q2) {
                $q2->whereNotNull('file_sertifikat')
                    ->where('file_sertifikat', '!=', '');
            })->orWhere(function ($q2) {
                $q2->whereNotNull('nomor_sertifikat')
                    ->where('nomor_sertifikat', '!=', '');
            });
        })
        ->whereIn(DB::raw('LOWER(TRIM(COALESCE(status_verifikasi, "")))'), [
            'valid',
            'terverifikasi',
            'diverifikasi',
            'verified',
        ])
        ->count();

        return view('mahasiswa.dashboard', compact(
            'pengajuanTerakhir',
            'statusPengajuanLabel',
            'lombaAktifCount',
            'sertifikatTerverifikasiCount'
        ));
    })->name('mahasiswa.dashboard');
});


// Katalog
Route::middleware('auth')->get('/katalog-lomba', function () {
    $lombas = Lomba::with('kategori')->latest()->get();

    return view('katalog.index', compact('lombas'));
})->name('katalog.index');


// Data dosen: semua role dapat melihat
Route::middleware(['auth', 'role:admin,dosen,mahasiswa'])->group(function () {
    Route::get('/dosen-data', [DosenController::class, 'index'])
        ->name('dosen-data.index');
});


// Pengajuan
Route::middleware(['auth', 'role:admin,dosen,mahasiswa'])->group(function () {

    Route::get('/pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index');

    Route::put('/pengajuan/{pengajuan}', [PengajuanController::class, 'update'])
        ->name('pengajuan.update');
});

// Khusus mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])
        ->name('pengajuan.create');

    Route::post('/pengajuan', [PengajuanController::class, 'store'])
        ->name('pengajuan.store');

    Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])
        ->name('pengajuan.edit');
});

// Khusus admin dan dosen
Route::middleware(['auth', 'role:admin,dosen'])->group(function () {

    Route::get('/pengajuan/{pengajuan}/validasi', [PengajuanController::class, 'validasi'])
        ->name('pengajuan.validasi');
});

// Admin dan mahasiswa dapat menghapus pengajuan
Route::middleware(['auth', 'role:admin,mahasiswa'])->group(function () {

    Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])
        ->name('pengajuan.destroy');
});


// Prestasi: semua role dapat melihat
Route::middleware(['auth', 'role:admin,dosen,mahasiswa'])->group(function () {

    Route::get('/prestasi', [PrestasiController::class, 'index'])
        ->name('prestasi.index');
});

// Admin dan mahasiswa dapat mengedit prestasi
Route::middleware(['auth', 'role:admin,mahasiswa'])->group(function () {

    Route::get('/prestasi/{prestasi}/edit', [PrestasiController::class, 'edit'])
        ->name('prestasi.edit');

    Route::put('/prestasi/{prestasi}', [PrestasiController::class, 'update'])
        ->name('prestasi.update');
});

// Khusus mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/prestasi/create', [PrestasiController::class, 'create'])
        ->name('prestasi.create');

    Route::post('/prestasi', [PrestasiController::class, 'store'])
        ->name('prestasi.store');

    Route::delete('/prestasi/{prestasi}', [PrestasiController::class, 'destroy'])
        ->name('prestasi.destroy');
});
