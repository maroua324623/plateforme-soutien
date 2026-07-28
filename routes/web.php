<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\SearchController;
// ===== PAGE D'ACCUEIL =====
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/search/users', [SearchController::class, 'users'])->name('search.users');

// ===== BASCULE DE LANGUE =====
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// ===== PAGE DE CONNEXION (RESTAURÉE) =====
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// ===== DASHBOARD =====
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ===== PROFIL =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ROUTES ADMIN =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});
// ===== FIN ROUTES ADMIN =====

require __DIR__.'/auth.php';
