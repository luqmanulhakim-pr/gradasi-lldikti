<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// ── Landing Page ──────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');

// 📌 Detail Kegiatan 📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌
Route::get('/kegiatan/{id}', [\App\Http\Controllers\KegiatanController::class, 'show'])->name('kegiatan.show');

// 📌 Detail Episode 📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌📌
Route::get('/episode/{id}', [\App\Http\Controllers\EpisodeController::class, 'show'])->name('episode.show');

// ── Galeri ────────────────────────────────────────────────────────────────────
Route::get('/galeri', [\App\Http\Controllers\GaleriController::class, 'index'])->name('galeri.index');
