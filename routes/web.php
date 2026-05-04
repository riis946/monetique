<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;


// Page d'accueil publique
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Routes d'authentification (Login, Register, etc.)
Auth::routes();

// Groupe de routes protégées (nécessite d'être connecté)
Route::middleware(['auth'])->group(function () {

    // Redirection automatique si quelqu'un tape encore /home
    Route::get('/home', function () {
        return redirect()->route('campaigns.index');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware(['auth']);

    // Route pour afficher la page du formulaire
    Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');

    // Page de gestion des campagnes
    Route::get('/manage-campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::post('/manage-campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::delete('/manage-campaigns/{id}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    Route::get('/transactions-history', function () {
        return view('transactions.history');
    })->name('transactions.history');

    Route::get('/statistics', function () {
        // On récupère l'adresse du contrat depuis le fichier .env
        $address = env('BLOCKCHAIN_CONTRACT_ADDRESS', '0x5FbDB2315678afecb367f032d93f642f64180aa3');

        return view('statistics.index', compact('address'));
    })->name('statistics.index')->middleware('auth');
});
