<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// ── Landing Page ──────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');

// ── Detail Kegiatan ───────────────────────────────────────────────────────────
Route::get('/kegiatan/{id}', [\App\Http\Controllers\KegiatanController::class, 'show'])->name('kegiatan.show');

// ── Galeri ────────────────────────────────────────────────────────────────────
Route::get('/galeri', [\App\Http\Controllers\GaleriController::class, 'index'])->name('galeri.index');
