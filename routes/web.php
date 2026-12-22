<?php

use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\JenisFasilitasController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WilayahController as AdminWilayahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kades\PenangananController as KadesPenangananController;
use App\Http\Controllers\Kadus\VerifikasiController as KadusVerifikasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\Rt\VerifikasiController as RtVerifikasiController;
use App\Http\Controllers\Warga\PengaduanController as WargaPengaduanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRouteName());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/peta-kerusakan', [PetaController::class, 'index'])
    ->middleware(['auth', 'role:warga,rt,kadus,kades,admin'])
    ->name('peta.index');

Route::middleware(['auth', 'role:admin,kades'])->prefix('laporan')->name('laporan.')->group(function (): void {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/csv', [LaporanController::class, 'exportCsv'])->name('csv');
    Route::get('/cetak', [LaporanController::class, 'cetak'])->name('cetak');
});

Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'warga'])->name('dashboard');
    Route::get('/pengaduan', [WargaPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/buat', [WargaPengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [WargaPengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [WargaPengaduanController::class, 'show'])->name('pengaduan.show');
});

Route::middleware(['auth', 'role:rt'])->prefix('rt')->name('rt.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'rt'])->name('dashboard');
    Route::get('/verifikasi', [RtVerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{pengaduan}', [RtVerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{pengaduan}', [RtVerifikasiController::class, 'proses'])->name('verifikasi.proses');
});

Route::middleware(['auth', 'role:kadus'])->prefix('kadus')->name('kadus.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'kadus'])->name('dashboard');
    Route::get('/verifikasi', [KadusVerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{pengaduan}', [KadusVerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{pengaduan}', [KadusVerifikasiController::class, 'proses'])->name('verifikasi.proses');
});

Route::middleware(['auth', 'role:kades'])->prefix('kades')->name('kades.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'kades'])->name('dashboard');
    Route::get('/penanganan', [KadesPenangananController::class, 'index'])->name('penanganan.index');
    Route::get('/monitoring', [KadesPenangananController::class, 'monitoring'])->name('monitoring.index');
    Route::get('/penanganan/{pengaduan}', [KadesPenangananController::class, 'show'])->name('penanganan.show');
    Route::post('/penanganan/{pengaduan}', [KadesPenangananController::class, 'proses'])->name('penanganan.proses');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('jenis-fasilitas', JenisFasilitasController::class)
        ->parameters(['jenis-fasilitas' => 'jenisFasilitas'])
        ->except(['show']);

    Route::get('/fasilitas/template-csv', [FasilitasController::class, 'downloadTemplate'])->name('fasilitas.template');
    Route::post('/fasilitas/import', [FasilitasController::class, 'import'])->name('fasilitas.import');
    Route::resource('fasilitas', FasilitasController::class)
        ->parameters(['fasilitas' => 'fasilitas'])
        ->except(['show']);

    Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');

    Route::resource('users', AdminUserController::class)->except(['show']);

    Route::get('/wilayah', [AdminWilayahController::class, 'index'])->name('wilayah.index');
    Route::get('/wilayah/dusun/create', [AdminWilayahController::class, 'createDusun'])->name('wilayah.dusun.create');
    Route::post('/wilayah/dusun', [AdminWilayahController::class, 'storeDusun'])->name('wilayah.dusun.store');
    Route::get('/wilayah/dusun/{dusun}/edit', [AdminWilayahController::class, 'editDusun'])->name('wilayah.dusun.edit');
    Route::put('/wilayah/dusun/{dusun}', [AdminWilayahController::class, 'updateDusun'])->name('wilayah.dusun.update');
    Route::delete('/wilayah/dusun/{dusun}', [AdminWilayahController::class, 'destroyDusun'])->name('wilayah.dusun.destroy');

    Route::get('/wilayah/rt/create', [AdminWilayahController::class, 'createRt'])->name('wilayah.rt.create');
    Route::post('/wilayah/rt', [AdminWilayahController::class, 'storeRt'])->name('wilayah.rt.store');
    Route::get('/wilayah/rt/{rt}/edit', [AdminWilayahController::class, 'editRt'])->name('wilayah.rt.edit');
    Route::put('/wilayah/rt/{rt}', [AdminWilayahController::class, 'updateRt'])->name('wilayah.rt.update');
    Route::delete('/wilayah/rt/{rt}', [AdminWilayahController::class, 'destroyRt'])->name('wilayah.rt.destroy');
});
