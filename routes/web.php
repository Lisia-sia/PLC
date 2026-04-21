<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\ProfileController;

// ==========================================
// 1. HALAMAN PUBLIK (PENGUNJUNG)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/program', [HomeController::class, 'programs'])->name('programs');
Route::get('/program/{slug}', [HomeController::class, 'programDetail'])->name('program.detail');
Route::get('/edukasi', [HomeController::class, 'articles'])->name('articles');
Route::get('/edukasi/{slug}', [HomeController::class, 'articleDetail'])->name('article.detail');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');

// ==========================================
// 2. FITUR FORMULIR PUBLIK
// ==========================================
Route::get('/donasi', [DonasiController::class, 'create'])->name('donasi.create');
Route::post('/donasi', [DonasiController::class, 'store'])->name('donasi.store');
Route::get('/donasi/success', [DonasiController::class, 'success'])->name('donasi.success');

Route::get('/relawan/daftar/{program_id?}', [VolunteerController::class, 'create'])->name('volunteers.create');
Route::post('/relawan/daftar', [VolunteerController::class, 'store'])->name('volunteers.store');
Route::get('/relawan/success', [VolunteerController::class, 'success'])->name('volunteers.success');

Route::get('/mitra/pengajuan', [MitraController::class, 'create'])->name('mitra.create');
Route::post('/mitra/pengajuan', [MitraController::class, 'store'])->name('mitra.store');
Route::get('/mitra/success', [MitraController::class, 'success'])->name('mitra.success');

// ==========================================
// 3. DASHBOARD MEMBER (Wajib Login)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 4. DASHBOARD ADMIN (Wajib Login + Role Admin)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Kelola Donasi
    Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
    Route::patch('/donasi/{id}/verify', [DonasiController::class, 'verify'])->name('donasi.verify');
    Route::patch('/donasi/{id}/reject', [DonasiController::class, 'reject'])->name('donasi.reject');

    // Kelola Relawan
    Route::get('/volunteers', [VolunteerController::class, 'index'])->name('volunteers.index');
    Route::patch('/volunteers/{id}/approve', [VolunteerController::class, 'approve'])->name('volunteers.approve');
    Route::patch('/volunteers/{id}/reject', [VolunteerController::class, 'reject'])->name('volunteers.reject');
    Route::delete('/volunteers/{id}', [VolunteerController::class, 'destroy'])->name('volunteers.destroy');

    // Kelola Mitra
    Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.index');
    Route::patch('/mitra/{id}/approve', [MitraController::class, 'approve'])->name('mitra.approve');
    Route::patch('/mitra/{id}/reject', [MitraController::class, 'reject'])->name('mitra.reject');
    Route::get('/mitra/{id}/download', [MitraController::class, 'downloadProposal'])->name('mitra.download');

    // Kelola Konten & Asset (Resource Routes)
    Route::resource('programs', ProgramController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('assets', AssetController::class);
});

require __DIR__.'/auth.php';