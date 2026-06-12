<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\KriteriaController;
use App\Http\Controllers\Web\SubKriteriaController;
use App\Http\Controllers\Web\UkmController;
use App\Http\Controllers\Web\PenilaianController;
use App\Http\Controllers\Web\AHPController;
use App\Http\Controllers\Web\SawController;
use App\Http\Controllers\Web\UserController;

// Public landing page (API notice)
Route::get('/', function () {
    return view('api_notice');
});

// Auth routes (public)
// User login (default)
Route::get('/login', [AuthController::class, 'showLoginUser'])->name('login.user');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login/admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'login'])->name('login.admin.post');
// User registration
Route::get('/register', [AuthController::class, 'showRegisterUser'])->name('register.user');
Route::post('/register', [AuthController::class, 'registerUser'])->name('register.user.post');
// Admin registration
Route::get('/register/admin', [AuthController::class, 'showRegisterAdmin'])->name('register.admin');
Route::post('/register/admin', [AuthController::class, 'registerAdmin'])->name('register.admin.post');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Admin routes (hanya admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Kriteria
        Route::resource('kriteria', KriteriaController::class);
        
        // Sub Kriteria
        Route::resource('sub-kriteria', SubKriteriaController::class);
        
        // UKM
        Route::resource('ukm', UkmController::class);
        
        // Penilaian Admin
        Route::resource('penilaian', PenilaianController::class);
        
        // AHP
        Route::get('/ahp', [AHPController::class, 'index'])->name('ahp.index');
        Route::post('/ahp', [AHPController::class, 'store'])->name('ahp.store');
        
        // SAW
        Route::get('/saw', [SawController::class, 'index'])->name('saw.index');
        Route::post('/saw/hitung', [SawController::class, 'hitung'])->name('saw.hitung');
    });
    
    // User routes (user yang sudah login)
    Route::middleware('role:user')->prefix('my')->name('user.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Web\UserDashboardController::class, 'index'])->name('dashboard');
        
        // UKM
        Route::get('/ukm', [UserController::class, 'ukmIndex'])->name('ukm.index');
        Route::get('/ukm/{id}', [UserController::class, 'ukmShow'])->name('ukm.show');
        
        // Hasil Penilaian (read-only)
        Route::get('/penilaian', [\App\Http\Controllers\Web\UserPenilaianController::class, 'index'])->name('penilaian.index');
        
        // Bobot Kriteria (AHP) - read-only
        Route::get('/bobot-kriteria', [UserController::class, 'bobotKriteria'])->name('bobot.index');

        Route::get('/ahp', [\App\Http\Controllers\Web\UserAhpController::class, 'index'])->name('ahp.index');
        Route::post('/ahp', [\App\Http\Controllers\Web\UserAhpController::class, 'store'])->name('ahp.store');
        
        // SAW (ranking personal user, alternatif/penilaian tetap dari admin)
        Route::get('/saw', [\App\Http\Controllers\Web\UserSawController::class, 'index'])->name('saw.index');
        Route::post('/saw/hitung', [\App\Http\Controllers\Web\UserSawController::class, 'hitung'])->name('saw.hitung');
        
        // Ranking
        Route::get('/ranking/pribadi', [\App\Http\Controllers\Web\UserSawController::class, 'rankingPribadi'])->name('ranking.pribadi');
        Route::get('/ranking/global', [\App\Http\Controllers\Web\UserSawController::class, 'rekomendasiGlobal'])->name('ranking.global');
    });
});

// User/Mahasiswa routes (PUBLIC - tidak perlu login)
Route::prefix('public')->name('public.')->group(function () {
    Route::get('/home', [UserController::class, 'home'])->name('home');
    Route::get('/ranking', [UserController::class, 'ranking'])->name('ranking');
    Route::get('/ukm', [UserController::class, 'ukmIndex'])->name('ukm.index');
    Route::get('/ukm/{id}', [UserController::class, 'ukmShow'])->name('ukm.show');
});
