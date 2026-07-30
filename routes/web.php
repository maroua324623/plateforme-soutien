<?php

use App\Http\Controllers\Professeur\StudentController;
use App\Http\Controllers\Professeur\DashboardController as ProfesseurDashboardController;
use App\Http\Controllers\Professeur\VideoController;
use App\Http\Controllers\Professeur\HomeworkController;
use App\Http\Controllers\Professeur\SubmissionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LevelController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController as AdminDashboardController;  // ← ALIAS

// ========== ROUTES ÉTUDIANT ==========
use App\Http\Controllers\Etudiant\DashboardController as EtudiantDashboardController;
use App\Http\Controllers\Etudiant\HomeworkController as EtudiantHomeworkController;
use App\Http\Controllers\Etudiant\VideoController as EtudiantVideoController;

// ========== ROUTES PUBLIQUES ==========
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/search/users', [SearchController::class, 'users'])->name('search.users');

// ===== BASCULE DE LANGUE =====
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// ===== PAGE DE CONNEXION =====
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// ===== API (PUBLIC) =====
Route::get('/api/levels/{level}/streams', [LevelController::class, 'streams'])->name('api.levels.streams');

// ===== DASHBOARD ADMIN =====
Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ===== PROFIL (TOUS LES UTILISATEURS) =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// ========== ROUTES PROFESSEUR (Maroua) ==========
Route::middleware(['auth', 'role:professeur'])
    ->prefix('professeur')
    ->name('professeur.')
    ->group(function () {
        Route::get('/dashboard', [ProfesseurDashboardController::class, 'index'])->name('dashboard');

        // ===== CHUNKED UPLOAD =====
        Route::post('/videos/chunk-upload', [App\Http\Controllers\ChunkedUploadController::class, 'uploadChunk'])
            ->name('videos.chunk-upload');

        Route::get('/classes', function () {
            return redirect()->route('professeur.dashboard');
        })->name('classes.index');
        Route::resource('videos', VideoController::class)->except(['show']);
        Route::get('classes/{class}/students', [StudentController::class, 'index'])->name('students.index');
        Route::resource('homeworks', HomeworkController::class)->except(['show']);
        Route::get('homeworks/{homework}/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::patch('submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
    });

// ========== ROUTES ÉTUDIANT (Maroua) ==========
Route::middleware(['auth', 'role:etudiant'])
    ->prefix('etudiant')
    ->name('etudiant.')
    ->group(function () {
        Route::get('/dashboard', [EtudiantDashboardController::class, 'index'])->name('dashboard');
        Route::get('/videos', [EtudiantVideoController::class, 'index'])->name('videos.index');
        Route::get('/videos/{video}', [EtudiantVideoController::class, 'show'])->name('videos.show');
        Route::get('/homeworks', [EtudiantHomeworkController::class, 'index'])->name('homeworks.index');
        Route::get('/homeworks/{homework}', [EtudiantHomeworkController::class, 'show'])->name('homeworks.show');
        Route::post('/homeworks/{homework}/submit', [EtudiantHomeworkController::class, 'submit'])->name('homeworks.submit');
    });

// ========== ROUTES ADMIN ==========
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);

    // ===== PROFIL ADMIN =====
    Route::get('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');
});

require __DIR__ . '/auth.php';
