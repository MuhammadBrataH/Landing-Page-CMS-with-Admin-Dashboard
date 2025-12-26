<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Models\Hero;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\Cta;
use App\Models\Setting;

// Landing Page (Public) - sekarang dinamis dari database
Route::get('/', function () {
    return view('landing', [
        'hero' => Hero::first(),
        'features' => Feature::orderBy('order')->get(),
        'galleries' => Gallery::latest()->get(),
        'cta' => Cta::first(),
        'settings' => Setting::first(),
    ]);
})->name('landing');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
    
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserController::class, 'register']);
});

// Logout Route (harus authenticated)
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

// User Dashboard (Protected - semua user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
});

// Admin Routes (Protected - hanya admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Hero Section
    Route::post('/hero/update', [AdminController::class, 'updateHero'])->name('admin.hero.update');
    
    // Features
    Route::post('/feature/store', [AdminController::class, 'storeFeature'])->name('admin.feature.store');
    Route::delete('/feature/{id}', [AdminController::class, 'deleteFeature'])->name('admin.feature.delete');
    
    // Gallery
    Route::post('/gallery/store', [AdminController::class, 'storeGallery'])->name('admin.gallery.store');
    Route::delete('/gallery/{id}', [AdminController::class, 'deleteGallery'])->name('admin.gallery.delete');
    
    // CTA Section
    Route::post('/cta/update', [AdminController::class, 'updateCta'])->name('admin.cta.update');
    
    // Settings
    Route::post('/settings/update', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    
    // User Management
    Route::put('/user/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.user.updateRole');
    Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
});
