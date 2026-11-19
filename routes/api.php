<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TechnologyController;
use Illuminate\Support\Facades\Route;

// Pertemuan 12: API publik hanya-baca (GET), otomatis berawalan /api.
// Semua route memakai limiter 'portfolio-api' (60 request per menit per IP, lihat AppServiceProvider).
Route::middleware('throttle:portfolio-api')->group(function () {
    Route::get('projects', [ProjectController::class, 'index'])->name('api.projects.index');
    // Detail lewat slug: draft, soft-deleted, dan ID numerik menghasilkan 404
    Route::get('projects/{project:slug}', [ProjectController::class, 'show'])->name('api.projects.show');

    // Latihan 2
    Route::get('categories', [CategoryController::class, 'index'])->name('api.categories.index');
    Route::get('technologies', [TechnologyController::class, 'index'])->name('api.technologies.index');
});
