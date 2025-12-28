<?php

use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

// Routes d'authentification par défaut (incluses avec Breeze : login, register, forgot password, etc.)
require __DIR__.'/auth.php';

// Dashboard accessible à tous les utilisateurs connectés (admin et étudiant)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ==================== ROUTES ADMIN ====================
Route::middleware(['auth', 'check.role:admin'])->group(function () {
    // CRUD complet pour la gestion des étudiants
    Route::resource('etudiants', EtudiantController::class);

    // Profil de l'admin (optionnel, si tu veux une vue différente)
    Route::get('/admin/profil', [ProfileController::class, 'show'])->name('admin.profil.show');

    // Gestion des utilisateurs (liste + suppression)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// ==================== ROUTES ÉTUDIANT ====================
Route::middleware(['auth'])->group(function () {
    // Profil personnel de l'étudiant
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
    
    // Changement de mot de passe
    Route::post('/profil/update-password', [ProfileController::class, 'updatePassword'])
         ->name('profil.update-password');
});

// ==================== ROUTES COMMUNES (authentifié) ====================
Route::middleware(['auth'])->group(function () {
    // Affichage du profil d'un utilisateur (accessible à l'admin et à l'utilisateur lui-même)
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    
    // Mise à jour du profil (nom, prénom, téléphone, photo, etc.)
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});

Route::post('/firebase-login', [FirebaseAuthController::class, 'login'])
    ->name('firebase.login');


use Illuminate\Support\Facades\File;

Route::get('/test-firebase-config', function () {
    $path = base_path(env('FIREBASE_CREDENTIALS'));
    
    return response()->json([
        'env_path_value' => env('FIREBASE_CREDENTIALS'),
        'full_path' => $path,
        'file_exists' => File::exists($path),
        'is_readable' => is_readable($path),
        'file_content_sample' => File::exists($path) ? substr(File::get($path), 0, 50) . '...' : 'Fichier introuvable'
    ]);
});