<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

// Public routes untuk user/mahasiswa (tanpa auth)
Route::get('/ukm', [App\Http\Controllers\Api\UkmController::class, 'index']);
Route::get('/ukm/{id}', [App\Http\Controllers\Api\UkmController::class, 'show']);
Route::get('/saw/ranking', [App\Http\Controllers\Api\SawController::class, 'ranking']);
Route::get('/ahp/bobot', [App\Http\Controllers\Api\AHPController::class, 'getBobot']);

// Protected routes (harus login)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::get('/user', [App\Http\Controllers\Api\AuthController::class, 'user']);

    // Admin routes (hanya admin)
    Route::middleware('role.api:admin')->group(function () {
        // Master Data - Kriteria
        Route::apiResource('kriteria', App\Http\Controllers\Api\KriteriaController::class)
            ->names([
                'index' => 'api.kriteria.index',
                'store' => 'api.kriteria.store',
                'show' => 'api.kriteria.show',
                'update' => 'api.kriteria.update',
                'destroy' => 'api.kriteria.destroy',
            ]);
        
        // Master Data - Sub Kriteria
        Route::apiResource('sub-kriteria', App\Http\Controllers\Api\SubKriteriaController::class)
            ->names([
                'index' => 'api.sub-kriteria.index',
                'store' => 'api.sub-kriteria.store',
                'show' => 'api.sub-kriteria.show',
                'update' => 'api.sub-kriteria.update',
                'destroy' => 'api.sub-kriteria.destroy',
            ]);
        
        // Master Data - UKM
        Route::apiResource('ukm', App\Http\Controllers\Api\UkmController::class)
            ->except(['index', 'show'])
            ->names([
                'store' => 'api.ukm.store',
                'update' => 'api.ukm.update',
                'destroy' => 'api.ukm.destroy',
            ]);
        
        // Input Penilaian Admin
        Route::apiResource('penilaian', App\Http\Controllers\Api\PenilaianController::class)
            ->names([
                'index' => 'api.penilaian.index',
                'store' => 'api.penilaian.store',
                'show' => 'api.penilaian.show',
                'update' => 'api.penilaian.update',
                'destroy' => 'api.penilaian.destroy',
            ]);
        
        // AHP - Bobot Kriteria
        Route::post('/ahp/bobot', [App\Http\Controllers\Api\AHPController::class, 'storeBobot']);
        
        // SAW - Perhitungan Admin
        Route::post('/saw/hitung', [App\Http\Controllers\Api\SawController::class, 'hitung']);
        Route::get('/saw/riwayat', [App\Http\Controllers\Api\SawController::class, 'riwayat']);
    });

    // User routes (user yang sudah login)
    Route::prefix('user')->name('api.user.')->middleware('role.api:user')->group(function () {
        // Hasil Penilaian (read-only)
        Route::get('/penilaian', [App\Http\Controllers\Api\UserPenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/{ukmId}', [App\Http\Controllers\Api\UserPenilaianController::class, 'show'])->name('penilaian.show');

        // Sub Kriteria (read-only)
        Route::get('/sub-kriteria', [App\Http\Controllers\Api\UserSubKriteriaController::class, 'index'])->name('sub-kriteria.index');
        Route::get('/sub-kriteria/{id}', [App\Http\Controllers\Api\UserSubKriteriaController::class, 'show'])->name('sub-kriteria.show');

        // Preferensi AHP (personal)
        Route::get('/ahp', [App\Http\Controllers\Api\UserAhpController::class, 'index'])->name('ahp.index');
        Route::post('/ahp', [App\Http\Controllers\Api\UserAhpController::class, 'store'])->name('ahp.store');

        // SAW personal + rekomendasi global
        Route::post('/saw/hitung', [App\Http\Controllers\Api\UserSawController::class, 'hitung'])->name('saw.hitung');
        Route::get('/saw/ranking', [App\Http\Controllers\Api\UserSawController::class, 'rankingPribadi'])->name('saw.ranking');
        Route::get('/saw/global', [App\Http\Controllers\Api\UserSawController::class, 'rekomendasiGlobal'])->name('saw.global');
    });
});
