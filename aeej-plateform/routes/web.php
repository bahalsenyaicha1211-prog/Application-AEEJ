<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\BureauController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\PaysController;
use App\Http\Controllers\Type_cotisationController;
use App\Http\Controllers\ConseilController;

// Toutes les routes API
Route::prefix('api')->group(function () {

    // ---------------- Membres ----------------
    Route::get('membres', [MembreController::class, 'index']); // lecture pour tous
    Route::get('membres/{matricule}', [MembreController::class, 'show']); // lecture pour tous
    Route::post('membres', [MembreController::class, 'store']); // création pour tous
    Route::put('membres/{matricule}', [MembreController::class, 'update']); // modification pour tous
    Route::delete('membres/{matricule}', [MembreController::class, 'destroy']); // suppression pour tous

    // ---------------- Activités ----------------
    Route::get('activites', [ActiviteController::class, 'index']); // lecture ouverte
    Route::get('activites/{idacti}', [ActiviteController::class, 'show']); // lecture ouverte
    Route::middleware(['auth', 'isChargeOrg'])->group(function () {
        Route::post('activites', [ActiviteController::class, 'store']); // écriture pour chargé org
        Route::put('activites/{idacti}', [ActiviteController::class, 'update']);
        Route::delete('activites/{idacti}', [ActiviteController::class, 'destroy']);
    });

    // ---------------- Bureau ----------------
    Route::get('bureaux', [BureauController::class, 'index']); // lecture ouverte
    Route::get('bureaux/{idposte}', [BureauController::class, 'show']); // lecture ouverte
    Route::middleware(['auth', 'isPresident'])->group(function () {
        Route::post('bureaux', [BureauController::class, 'store']); // écriture pour président
        Route::put('bureaux/{idposte}', [BureauController::class, 'update']);
        Route::delete('bureaux/{idposte}', [BureauController::class, 'destroy']);
    });

    // ---------------- Cotisation ----------------
    Route::get('cotisations', [CotisationController::class, 'index']); // lecture pour tous (ou restreint)
    Route::get('cotisations/{idcotisation}', [CotisationController::class, 'show']);
    Route::middleware(['auth', 'isTresorier'])->group(function () {
        Route::post('cotisations', [CotisationController::class, 'store']); // écriture trésorier
        Route::put('cotisations/{idcotisation}', [CotisationController::class, 'update']);
        Route::delete('cotisations/{idcotisation}', [CotisationController::class, 'destroy']);
    });

    // ---------------- Finance ----------------
    Route::get('finances', [FinanceController::class, 'index']); // lecture pour tous
    Route::get('finances/{idfinance}', [FinanceController::class, 'show']); // lecture pour tous
    Route::middleware(['auth', 'isCommissaire'])->group(function () {
        Route::post('finances', [FinanceController::class, 'store']); // écriture commissaire
        Route::put('finances/{idfinance}', [FinanceController::class, 'update']);
        Route::delete('finances/{idfinance}', [FinanceController::class, 'destroy']);
    });

    // ---------------- Département ----------------
    Route::get('departements', [DepartementController::class, 'index']); // lecture pour tous
    Route::get('departements/{iddep}', [DepartementController::class, 'show']); // lecture pour tous

    // ---------------- Pays ----------------
    Route::get('pays', [PaysController::class, 'index']); // lecture pour tous
    Route::get('pays/{idpays}', [PaysController::class, 'show']); // lecture pour tous

    // ---------------- Type Cotisations ----------------
    Route::get('type_cotisations', [Type_cotisationController::class, 'index']); // lecture pour tous
    Route::get('type_cotisations/{id}', [Type_cotisationController::class, 'show']); // lecture pour tous
    Route::middleware(['auth', 'isTresorier'])->group(function () {
        Route::post('type_cotisations', [Type_cotisationController::class, 'store']); // écriture trésorier
        Route::put('type_cotisations/{id}', [Type_cotisationController::class, 'update']);
        Route::delete('type_cotisations/{id}', [Type_cotisationController::class, 'destroy']);
    });

    // ---------------- Conseil ----------------
    Route::get('conseils', [ConseilController::class, 'index']); // lecture pour tous
    Route::get('conseils/{idconseil}', [ConseilController::class, 'show']); // lecture pour tous
    Route::middleware(['auth', 'isPresident'])->group(function () {
        Route::post('conseils', [ConseilController::class, 'store']); // écriture président
        Route::put('conseils/{idconseil}', [ConseilController::class, 'update']);
        Route::delete('conseils/{idconseil}', [ConseilController::class, 'destroy']);
    });
});
