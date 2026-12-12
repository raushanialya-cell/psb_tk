<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\CalonSiswaController;
use App\Http\Controllers\AdministrasiController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'index'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

Route::middleware('auth')->group(function () {

    
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    

    Route::resource('orang-tua', OrangTuaController::class)
        ->parameters(['orang-tua' => 'orang_tua'])
        ->except(['show']);

    

    Route::resource('calon-siswa', CalonSiswaController::class)
        ->parameters(['calon-siswa' => 'calon_siswa'])
        ->except(['show']);

    

    Route::get('/periode', [AdministrasiController::class, 'periodeIndex'])
        ->name('periode.index');

    Route::get('/periode/create', [AdministrasiController::class, 'periodeCreate'])
        ->name('periode.create');

    Route::post('/periode', [AdministrasiController::class, 'periodeStore'])
        ->name('periode.store');

    Route::get('/periode/{periode}/edit', [AdministrasiController::class, 'periodeEdit'])
        ->name('periode.edit');

    Route::put('/periode/{periode}', [AdministrasiController::class, 'periodeUpdate'])
        ->name('periode.update');

    Route::delete('/periode/{periode}', [AdministrasiController::class, 'periodeDestroy'])
        ->name('periode.destroy');

    

    Route::get('/pendaftaran', [AdministrasiController::class, 'pendaftaranIndex'])
        ->name('pendaftaran.index');

    Route::get('/pendaftaran/create', [AdministrasiController::class, 'pendaftaranCreate'])
        ->name('pendaftaran.create');

    Route::post('/pendaftaran', [AdministrasiController::class, 'pendaftaranStore'])
        ->name('pendaftaran.store');

    Route::get('/pendaftaran/{pendaftaran}/edit', [AdministrasiController::class, 'pendaftaranEdit'])
        ->name('pendaftaran.edit');

    Route::put('/pendaftaran/{pendaftaran}', [AdministrasiController::class, 'pendaftaranUpdate'])
        ->name('pendaftaran.update');

    Route::delete('/pendaftaran/{pendaftaran}', [AdministrasiController::class, 'pendaftaranDestroy'])
        ->name('pendaftaran.destroy');

    

    Route::get('/verifikasi', [AdministrasiController::class, 'verifikasi'])
        ->name('verifikasi.index');

    Route::put('/verifikasi/{pendaftaran}', [AdministrasiController::class, 'verifikasiUpdate'])
        ->name('verifikasi.update');

    

    Route::get('/siswa-diterima', [AdministrasiController::class, 'diterima'])
        ->name('diterima.index');

    

    Route::get('/laporan', [AdministrasiController::class, 'laporan'])
        ->name('laporan.index');

    // PENGGUNA

    Route::get('/pengguna', [AdministrasiController::class, 'penggunaIndex'])
        ->name('pengguna.index');

    Route::get('/pengguna/create', [AdministrasiController::class, 'penggunaCreate'])
        ->name('pengguna.create');

    Route::post('/pengguna', [AdministrasiController::class, 'penggunaStore'])
        ->name('pengguna.store');

    Route::get('/pengguna/{pengguna}/edit', [AdministrasiController::class, 'penggunaEdit'])
        ->name('pengguna.edit');

    Route::put('/pengguna/{pengguna}', [AdministrasiController::class, 'penggunaUpdate'])
        ->name('pengguna.update');

    Route::delete('/pengguna/{pengguna}', [AdministrasiController::class, 'penggunaDestroy'])
        ->name('pengguna.destroy');

    

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});