<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ParkirController;
use App\Http\Controllers\PublicParkirController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/parkir', [PublicParkirController::class, 'index'])->name('parkir.index');
Route::get('/parkir/{id}', [PublicParkirController::class, 'show'])->name('parkir.show');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'ActionLogin'])->name('action.Login');
Route::post('/logout', [LoginController::class, 'ActionLogout'])->name('actionLogout');

/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN (hanya setelah login)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Export PDF (harus didefinisikan sebelum resource agar tidak bentrok dengan {parkir})
    Route::get('/parkir/export/pdf', [ParkirController::class, 'exportPdf'])->name('parkir.pdf');
    Route::get('/parkir/{id}/export/pdf', [ParkirController::class, 'exportPdfById'])->name('parkir.pdfSingle');

    // CRUD lengkap: index, create, store, show, edit, update, destroy
    Route::resource('parkir', ParkirController::class)
        ->parameters(['parkir' => 'id']);
});
