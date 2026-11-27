<?php

use App\Http\Controllers\C_konfigurasi;
use App\Http\Controllers\C_main;
use App\Http\Controllers\Laporan\C_laporanSales;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('api.guest')->group(function () {
    Route::get('/', [C_main::class, 'login'])->name('login');
    Route::get('/login', [C_main::class, 'login'])->name('login');
    Route::post('/doLogin', [C_main::class, 'doLogin'])->name('doLogin');
});

Route::get('/Dashboard_pengajuan', [C_main::class, 'starter'])->name('starter');
Route::get('/keluhanSaranPelanggan', [C_main::class, 'starter'])->name('starter');

Route::middleware('api.auth')->group(function () {
    Route::get('/starter', [C_main::class, 'starter'])->name('starter');
    Route::get('/starter2', [C_main::class, 'starter2']);
});

Route::get('/test', [C_main::class, 'test'])->name('test');

Route::get('/change-navbar', [C_main::class, 'changeNavbar'])->name('change-navbar');

Route::middleware('api.auth')->group(function () {
    Route::get('/dashboard', [C_main::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [C_main::class, 'logout'])->name('logout');
    Route::get('/search', [C_main::class, 'search'])->name('search');
});

Route::middleware(['api.auth','menu.access'])->group(function () {
    Route::controller(C_laporanSales::class)->group(function () {
        Route::get('/LapSales_Cabang', 'LapSales_Cabang')->name('LapSales_Cabang');
        Route::get('/LapSales_Prins', 'LapSales_Prins')->name('LapSales_Prins');
        Route::post('/getLapSales_Cabang', 'getLapSales_Cabang')->name('getLapSales_Cabang');
        Route::post('/LapSales_pdf', 'LapSales_pdf');
        Route::get('/LapSales_Prins', 'LapSales_Prins');
        Route::post('/getLapSales_Prinsipal', 'getLapSales_Prinsipal');
    });
});


Route::middleware(['api.auth'])->group(function () {
    Route::controller(C_konfigurasi::class)->group(function () {
        Route::get('/setting', 'setting');
        Route::post('/detail_config', 'detail_data');
        Route::post('/save_config', 'save_data');
    });
});
