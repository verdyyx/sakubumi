<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriSampahController;
use App\Http\Controllers\Admin\PencairanController as AdminPencairanController;
use App\Http\Controllers\Admin\SetoranController as AdminSetoranController;
use App\Http\Controllers\Auth\DaftarController;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\PilihPeranController;
use App\Http\Controllers\Nasabah\DashboardController as NasabahDashboardController;
use App\Http\Controllers\Nasabah\DompetController as NasabahDompetController;
use App\Http\Controllers\Nasabah\PencairanController as NasabahPencairanController;
use App\Http\Controllers\Nasabah\SetoranController as NasabahSetoranController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\SetoranController as PetugasSetoranController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\KatalogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Publik
|--------------------------------------------------------------------------
*/
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

/*
|--------------------------------------------------------------------------
| Route Autentikasi Per Peran
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/pilih-peran', PilihPeranController::class)->name('login.pilih');
    Route::get('/masuk/{role}', [MasukController::class, 'form'])->name('login.form');
    Route::post('/masuk/{role}', [MasukController::class, 'proses'])->name('login.proses');

    Route::get('/daftar', [DaftarController::class, 'form'])->name('daftar.form');
    Route::post('/daftar', [DaftarController::class, 'proses'])->name('daftar.proses');
});

Route::post('/keluar', [MasukController::class, 'keluar'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Route Nasabah
|--------------------------------------------------------------------------
*/
Route::prefix('nasabah')
    ->name('nasabah.')
    ->middleware(['auth', 'active', 'role:nasabah'])
    ->group(function () {
        Route::get('/dashboard', NasabahDashboardController::class)->name('dashboard');

        Route::get('/setoran', [NasabahSetoranController::class, 'index'])->name('setoran.index');
        Route::get('/setoran/ajukan', [NasabahSetoranController::class, 'create'])->name('setoran.create');
        Route::post('/setoran', [NasabahSetoranController::class, 'store'])->name('setoran.store');
        Route::get('/setoran/{setoran}', [NasabahSetoranController::class, 'show'])->name('setoran.show');
        Route::post('/setoran/{setoran}/batalkan', [NasabahSetoranController::class, 'batalkan'])->name('setoran.batalkan');

        Route::get('/dompet', [NasabahDompetController::class, 'index'])->name('dompet.index');

        Route::get('/pencairan', [NasabahPencairanController::class, 'index'])->name('pencairan.index');
        Route::get('/pencairan/ajukan', [NasabahPencairanController::class, 'create'])->name('pencairan.create');
        Route::post('/pencairan', [NasabahPencairanController::class, 'store'])->name('pencairan.store');
        Route::get('/pencairan/{pencairan}', [NasabahPencairanController::class, 'show'])->name('pencairan.show');
    });

/*
|--------------------------------------------------------------------------
| Route Petugas
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'active', 'role:petugas'])
    ->group(function () {
        Route::get('/dashboard', PetugasDashboardController::class)->name('dashboard');

        Route::get('/antrean', [PetugasSetoranController::class, 'antrean'])->name('antrean');
        Route::get('/riwayat', [PetugasSetoranController::class, 'riwayat'])->name('riwayat');
        Route::get('/setoran/{setoran}', [PetugasSetoranController::class, 'show'])->name('setoran.show');
        Route::post('/setoran/{setoran}/timbang', [PetugasSetoranController::class, 'timbang'])->name('setoran.timbang');
        Route::post('/setoran/{setoran}/validasi', [PetugasSetoranController::class, 'validasi'])->name('setoran.validasi');
        Route::post('/setoran/{setoran}/tolak', [PetugasSetoranController::class, 'tolak'])->name('setoran.tolak');
    });

/*
|--------------------------------------------------------------------------
| Route Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::resource('kategori', KategoriSampahController::class);
        Route::post('/kategori/{kategori}/harga', [KategoriSampahController::class, 'simpanHarga'])
            ->name('kategori.harga.store');

        Route::get('/setoran', [AdminSetoranController::class, 'index'])->name('setoran.index');
        Route::get('/setoran/{setoran}', [AdminSetoranController::class, 'show'])->name('setoran.show');
        Route::post('/setoran/{setoran}/validasi', [AdminSetoranController::class, 'validasi'])->name('setoran.validasi');
        Route::post('/setoran/{setoran}/tolak', [AdminSetoranController::class, 'tolak'])->name('setoran.tolak');

        Route::get('/pencairan', [AdminPencairanController::class, 'index'])->name('pencairan.index');
        Route::get('/pencairan/{pencairan}', [AdminPencairanController::class, 'show'])->name('pencairan.show');
        Route::post('/pencairan/{pencairan}/setujui', [AdminPencairanController::class, 'setujui'])->name('pencairan.setujui');
        Route::post('/pencairan/{pencairan}/bayar', [AdminPencairanController::class, 'bayar'])->name('pencairan.bayar');
        Route::post('/pencairan/{pencairan}/tolak', [AdminPencairanController::class, 'tolak'])->name('pencairan.tolak');
    });
