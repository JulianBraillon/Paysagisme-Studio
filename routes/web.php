<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées
Route::middleware('auth')->group(function () {
    
    // Routes Client
    Route::prefix('client')->name('client.')->middleware('check.role:client')->group(function () {
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
        Route::get('/devis', [ClientController::class, 'mesDevis'])->name('devis');
        Route::get('/devis/create', [ClientController::class, 'createDevis'])->name('devis.create');
        Route::post('/devis', [ClientController::class, 'storeDevis'])->name('devis.store');
        Route::get('/profil', [ClientController::class, 'profil'])->name('profil');
        Route::put('/profil', [ClientController::class, 'updateProfil'])->name('profil.update');
        Route::delete('/compte', [ClientController::class, 'destroyCompte'])->name('compte.destroy');
        Route::delete('/devis/{devis}', [ClientController::class, 'destroyDevis'])->name('devis.destroy');
        Route::put('/devis/{devis}', [ClientController::class, 'updateDevis'])->name('devis.update');
    });
    
    // Routes Admin
    Route::prefix('admin')->name('admin.')->middleware('check.role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/clients', [AdminController::class, 'clients'])->name('clients');
        Route::delete('/clients/{client}', [AdminController::class, 'destroyClient'])->name('client.destroy');
        Route::get('/devis', [AdminController::class, 'devis'])->name('devis');
        Route::patch('/devis/{devis}/statut', [AdminController::class, 'updateStatut'])->name('devis.statut');
        Route::delete('/devis/{devis}', [AdminController::class, 'destroyDevis'])->name('devis.destroy');
        Route::get('/clients/create', [AdminController::class, 'createClient'])->name('client.create');
        Route::post('/clients', [AdminController::class, 'storeClient'])->name('client.store');
    });
});