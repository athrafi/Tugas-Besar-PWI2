<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AudioController;

// Route bawaan user (biarin aja)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- ROUTES API VOXIFY KITA ---

// Group Route Project
Route::get('/projects', [ProjectController::class, 'index']); // Lihat semua
Route::post('/projects', [ProjectController::class, 'store']); // Bikin baru
Route::get('/projects/{id}', [ProjectController::class, 'show']); // Lihat detail

// Group Route Audio
Route::post('/audio/upload', [AudioController::class, 'store']); // Upload rekaman
Route::delete('/audio/{id}', [AudioController::class, 'destroy']); // Hapus rekaman
// Route Text-to-Speech (TTS)
Route::post('/audio/tts', [AudioController::class, 'generateTTS']);