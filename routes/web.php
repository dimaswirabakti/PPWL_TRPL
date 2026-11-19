<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pertemuan10Controller;
use App\Http\Controllers\Pertemuan11Controller;
use App\Http\Controllers\Pertemuan12Controller;
use App\Http\Controllers\Pertemuan8Controller;
use App\Http\Controllers\Pertemuan9Controller;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', fn () => view('home'))->name('home');
Route::get('/about', fn () => view('about'))->name('about');
Route::get('/education', fn () => view('education'))->name('education');

Route::get('pertemuan-8', [Pertemuan8Controller::class, 'index'])->name('pertemuan8.index');
Route::get('pertemuan-9', [Pertemuan9Controller::class, 'index'])->name('pertemuan9.index');
Route::get('pertemuan-10', [Pertemuan10Controller::class, 'index'])->name('pertemuan-10');
Route::get('pertemuan-11', [Pertemuan11Controller::class, 'index'])->name('pertemuan-11');
Route::get('pertemuan-12', [Pertemuan12Controller::class, 'index'])->name('pertemuan-12');

// Pertemuan 10: portfolio publik, hanya project published
// Pertemuan 11: daftar mendukung search/filter/sort, detail memakai slug (bukan ID)
Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('portfolio/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Pertemuan 12: form contact publik, kiriman dibatasi 3 per menit per IP (limiter 'contact')
Route::get('contact', [ContactController::class, 'create'])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

// Wajib login
// Semua route projects dikunci, user yang membukanya dialihkan ke /login.
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('profile-saya', fn () => view('profile-saya'))->name('profile-saya');
    Route::get('projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::patch('projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('projects/{id}/force', [ProjectController::class, 'forceDelete'])->name('projects.force-delete');

    // Pertemuan 10: galeri gambar per project
    Route::post('projects/{project}/images', [ProjectGalleryController::class, 'store'])->name('projects.images.store');
    Route::put('projects/{project}/images/{image}', [ProjectGalleryController::class, 'update'])->name('projects.images.update');
    Route::delete('projects/{project}/images/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.images.destroy');

    Route::resource('projects', ProjectController::class);

    // Pertemuan 10: kelola nama skill
    Route::get('skills', [SkillController::class, 'index'])->name('skills.index');
    Route::get('skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit');
    Route::put('skills/{skill}', [SkillController::class, 'update'])->name('skills.update');

    // Pertemuan 12: kotak masuk pesan dari form contact
    Route::get('contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
});

// Login + admin
// Dua middleware berurutan: auth dulu, lalu admin (EnsureAdmin)
Route::get('pertemuan-9/admin', [Pertemuan9Controller::class, 'admin'])
    ->middleware(['auth', 'admin'])
    ->name('pertemuan9.admin');

// Route login/logout dari Breeze. Tanpa baris ini muncul "Route [login] not defined"
require __DIR__.'/auth.php';
