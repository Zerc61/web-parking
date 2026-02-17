<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\Owner\OwnerController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth','role:admin'])->group(function () {
     Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('users', UserController::class);
    Route::resource('tarif', TarifController::class);
    Route::resource('area', AreaController::class);
    Route::get('/admin/log', [LogController::class, 'index'])
    ->name('log.index');
});

Route::middleware(['auth','role:petugas'])->group(function () {
  Route::get('/petugas/dashboard', fn() => view('petugas.dashboard'))->name('petugas.dashboard');
    Route::resource('transaksi', TransaksiController::class);
     Route::resource('kendaraan', KendaraanController::class);
    Route::post('transaksi/{id}/keluar', [TransaksiController::class,'keluar'])->name('transaksi.keluar');
    Route::get('transaksi/{id}/struk', [TransaksiController::class,'struk'])->name('transaksi.struk');
});

Route::middleware(['auth','role:owner'])->group(function () {
   Route::get('/owner/dashboard',[OwnerController::class,'dashboard'])
        ->name('owner.dashboard');
    Route::get('/laporan', [OwnerController::class,'laporan'])->name('owner.laporan');
    Route::get('/log', [OwnerController::class,'log'])->name('owner.log');
});
