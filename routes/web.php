<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\SiswaUjianController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\Admin\AdminUjianController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\Admin\AdminImportSiswaController;
use App\Http\Controllers\BankSoalController;
use App\Http\Controllers\Admin\AdminGuruMapelController;
use App\Http\Controllers\GuruMapelController;
use App\Http\Controllers\BankSoalImportController;
use App\Http\Controllers\Admin\AdminGuruController;
use App\Http\Controllers\Admin\AdminSiswaController;
use App\Http\Controllers\Admin\AdminPelanggaranController;
use App\Http\Controllers\Admin\AdminKeputusanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'super_admin' => redirect()->route('admin.dashboard'),
        'guru'        => redirect()->route('guru.dashboard'),
        default       => redirect()->route('siswa.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('mapel', MapelController::class)->except(['show']);
    Route::post('siswa/status-massal', [AdminSiswaController::class, 'statusMassal'])->name('siswa.status-massal');
    Route::patch('siswa/{user}/status', [AdminSiswaController::class, 'ubahStatus'])->name('siswa.status');
    Route::resource('guru', AdminGuruController::class)->except(['show'])->parameters(['guru' => 'user']);
    Route::resource('siswa', AdminSiswaController::class)->except(['show'])->parameters(['siswa' => 'user']);
    Route::get('/ujian', [AdminUjianController::class, 'index'])->name('ujian.index');
    Route::patch('/ujian/{ujian}/token', [AdminUjianController::class, 'gantiToken'])->name('ujian.token');
    Route::get('/pelanggaran', [AdminPelanggaranController::class, 'index'])->name('pelanggaran.index');
    Route::get('/pelanggaran/{siswa}/{ujian}/keputusan', [AdminKeputusanController::class, 'form'])->name('pelanggaran.keputusan.form');
    Route::post('/pelanggaran/{siswa}/{ujian}/keputusan', [AdminKeputusanController::class, 'simpan'])->name('pelanggaran.keputusan.simpan');
    Route::resource('rombel', RombelController::class)->except(['show']);
    Route::get('/import-siswa', [AdminImportSiswaController::class, 'form'])->name('import-siswa.form');
    Route::get('/import-siswa/template', [AdminImportSiswaController::class, 'template'])->name('import-siswa.template');
    Route::post('/import-siswa', [AdminImportSiswaController::class, 'proses'])->name('import-siswa.proses');
    Route::get('guru-mapel', [AdminGuruMapelController::class, 'index'])->name('guru-mapel.index');
    Route::post('guru-mapel/{mapel}', [AdminGuruMapelController::class, 'simpan'])->name('guru-mapel.simpan');
    Route::post('guru-mapel/rombel/{rombel}', [AdminGuruMapelController::class, 'simpanRombel'])->name('guru-mapel.rombel');
    Route::post('guru-mapel/{mapel}/semua-rombel', [AdminGuruMapelController::class, 'simpanSemuaRombel'])->name('guru-mapel.semua-rombel');
    Route::post('rombel/salin', [RombelController::class, 'salin'])->name('rombel.salin');
});

Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
    Route::resource('ujian', UjianController::class)->except(['index']);
    Route::resource('ujian.soal', SoalController::class)->shallow();
    Route::get('/ujian/{ujian}/rekap', [UjianController::class, 'rekapNilai'])->name('ujian.rekap');
    Route::get('/ujian/{ujian}/rekap/{siswa}', [UjianController::class, 'detailSiswa'])->name('ujian.rekap.detail');
    Route::resource('bank-soal', BankSoalController::class)->parameters(['bank-soal' => 'bankSoal'])->except(['show']);
    Route::get('mapel-saya', [GuruMapelController::class, 'index'])->name('mapel-saya.index');
    Route::post('mapel-saya/{mapel}/konfirmasi', [GuruMapelController::class, 'konfirmasi'])->name('mapel-saya.konfirmasi');
    Route::get('mapel-saya/{mapel}/ujian', [GuruMapelController::class, 'ujian'])->name('mapel-saya.ujian');
    Route::post('ujian/{ujian}/duplikasi', [UjianController::class, 'duplikasi'])->name('ujian.duplikasi');
    Route::get('bank-soal/import', [BankSoalImportController::class, 'form'])->name('bank-soal.import.form');
    Route::get('bank-soal/import/template', [BankSoalImportController::class, 'template'])->name('bank-soal.import.template');
    Route::post('bank-soal/import', [BankSoalImportController::class, 'proses'])->name('bank-soal.import.proses');
    Route::get('ujian/{ujian}/bank-soal', [SoalController::class, 'bank'])->name('ujian.bank');
    Route::post('ujian/{ujian}/bank-soal', [SoalController::class, 'salinDariBank'])->name('ujian.bank.salin');
});

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');

    Route::prefix('siswa/ujian')->name('siswa.ujian.')->group(function () {
        Route::post('/{ujian}/mulai', [SiswaUjianController::class, 'mulai'])->name('mulai');
        Route::get('/{ujian}/kerjakan/{nomor?}', [SiswaUjianController::class, 'kerjakan'])->name('kerjakan');

        // Maksimal 120 request per menit per akun siswa (longgar supaya flush antrean offline tidak kena 429)
        Route::post('/{ujian}/jawab', [SiswaUjianController::class, 'jawab'])
            ->middleware('throttle:120,1')
            ->name('jawab');

        Route::post('/{ujian}/selesai', [SiswaUjianController::class, 'selesai'])->name('selesai');

        // Longgar juga: Tab Locker bisa memicu beberapa laporan beruntun
        Route::post('/{ujian}/lapor-pelanggaran', [SiswaUjianController::class, 'laporPelanggaran'])
            ->middleware('throttle:60,1')
            ->name('lapor');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';