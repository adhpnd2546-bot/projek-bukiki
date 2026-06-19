<?php

use App\Http\Controllers\AnamnesaController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - PMB Sri Andayani, Amd.Keb
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');  
});

// ─── AUTH ROUTES ──────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── AUTHENTICATED ROUTES ─────────────────────────────────────────────────────
Route::middleware(['auth', 'no.cache'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/count', [NotificationController::class, 'getCount'])->name('notifications.count');
    Route::get('/notifications/list', [NotificationController::class, 'getNotifications'])->name('notifications.list');

    // Pasien
    Route::prefix('pasien')->name('pasien.')->group(function () {
        Route::get('/', [PasienController::class, 'index'])->name('index');
        Route::get('/create', [PasienController::class, 'create'])->name('create');
        Route::post('/', [PasienController::class, 'store'])->name('store');
        Route::get('/{pasien}', [PasienController::class, 'show'])->name('show');
        Route::get('/{pasien}/edit', [PasienController::class, 'edit'])->name('edit');
        Route::put('/{pasien}', [PasienController::class, 'update'])->name('update');
        Route::delete('/{pasien}', [PasienController::class, 'destroy'])->name('destroy');
    });

    // Pelayanan — Pilih pasien untuk pemeriksaan
    Route::get('/pelayanan/pilih-pasien', [AnamnesaController::class, 'pilihPasien'])->name('pelayanan.pilih-pasien');

    // Anamnesa — single page form
    Route::prefix('anamnesa/{pasien}')->name('anamnesa.')->group(function () {
        Route::get('/', [AnamnesaController::class, 'show'])->name('show');
        Route::post('/', [AnamnesaController::class, 'store'])->name('store');
        Route::get('/selesai', [AnamnesaController::class, 'selesai'])->name('selesai');
    });

    // Pemeriksaan
    Route::resource('pemeriksaan', PemeriksaanController::class)->except(['create', 'edit']);

    // Tanya Jawab (Dashboard)
    Route::prefix('dashboard/tanya-jawab')->name('dashboard.faq.')->group(function () {
        Route::get('/', [FAQController::class, 'dashboard'])->name('index');
        Route::get('/{faq}/jawab', [FAQController::class, 'edit'])->name('edit');
        Route::put('/{faq}', [FAQController::class, 'update'])->name('update');
        Route::delete('/{faq}', [FAQController::class, 'destroy'])->name('destroy');
    });

    // Artikel (Dashboard)
    Route::prefix('dashboard/artikel')->name('dashboard.artikel.')->group(function () {
        Route::get('/', [ArticleController::class, 'dashboard'])->name('index');
        Route::get('/create', [ArticleController::class, 'create'])->name('create');
        Route::post('/', [ArticleController::class, 'store'])->name('store');
        Route::get('/{article}/edit', [ArticleController::class, 'edit'])->name('edit');
        Route::put('/{article}', [ArticleController::class, 'update'])->name('update');
        Route::delete('/{article}', [ArticleController::class, 'destroy'])->name('destroy');
    });
});

// ─── KLINIK BUNDA (Public Frontend) ──────────────────────────────────────────
Route::get('/klinik', [HomeController::class, 'index'])->name('klinik.home');

Route::prefix('klinik')->name('klinik.')->group(function () {
    Route::get('/tanya-jawab', [FAQController::class, 'index'])->name('faq');
    Route::post('/tanya-jawab', [FAQController::class, 'store'])->name('faq.store');
    Route::get('/lokasi', [LokasiController::class, 'index'])->name('lokasi');
    Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
    Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('artikel.show');
});
