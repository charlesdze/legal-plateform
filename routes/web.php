<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LawyerProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\LegalCaseController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseFileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PaymentController;
// 1. Routes Publiques (Accessibles à tous)
Route::get('/', function () {
    return view('welcome');
});

// 2. Routes Protégées (Utilisateurs connectés uniquement)
Route::middleware(['auth', 'verified'])->group(function () {

    // --- TABLEAU DE BORD ---
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- MODULE AVOCATS ---
    // Consultation de l'annuaire (pour les clients)
    Route::get('/lawyers', [LawyerProfileController::class, 'index'])->name('lawyers.index');
    Route::get('/lawyers/{lawyerProfile}', [LawyerProfileController::class, 'show'])->name('lawyers.show');
    
    // Gestion du profil (pour l'avocat)
    Route::get('/profile/lawyer/edit', [LawyerProfileController::class, 'edit'])->name('lawyer.profile.edit');
    Route::put('/profile/lawyer/update', [LawyerProfileController::class, 'update'])->name('lawyer.profile.update');

    // --- MODULE RENDEZ-VOUS ---
    Route::resource('appointments', AppointmentController::class);
    // Route spécifique pour changer le statut (Confirmer/Annuler)
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');

    // --- MODULE DOSSIERS JURIDIQUES (CASES) ---
    Route::resource('cases', LegalCaseController::class);

    // --- MODULE DOCUMENTS ---
    // Upload de document dans un dossier spécifique
    Route::post('/cases/{case}/documents', [DocumentController::class, 'store'])->name('documents.store');
    // Téléchargement sécurisé
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
 

    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/cases/create', [CaseController::class, 'create'])->name('cases.create');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/video-conference', [DashboardController::class, 'videoRoom'])->name('video.room');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payments', [DashboardController::class, 'paymentIndex'])->name('payment.index');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
});


Route::middleware(['auth'])->group(function () {
    // Cette ligne crée automatiquement les routes index, create, store, show, etc.
    Route::resource('cases', CaseFileController::class);
});
// Toutes les routes ici nécessitent d'être connecté
Route::middleware(['auth'])->group(function () {
    
    // Gestion des dossiers (Placée à l'intérieur du middleware auth)
    Route::resource('cases', CaseFileController::class);

    // Routes de gestion des utilisateurs (Admin seulement)
    // On peut ajouter un préfixe 'admin' pour plus de clarté
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    Route::middleware(['auth'])->group(function () {
    // ... tes autres routes

    // Route pour afficher la page des paiements
    Route::get('/payments', [PaymentController::class, 'index'])->name('payment.index');

    // AJOUTE CETTE LIGNE : Route pour enregistrer le paiement
    Route::post('/payments', [PaymentController::class, 'store'])->name('payment.store');
   

Route::middleware(['auth'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payment.store');
});
});

});

Route::resource('cases', CaseFileController::class);
require __DIR__.'/auth.php';