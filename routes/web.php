<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\SoinDentaireController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\MedicamentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('cabinet-majda-bouzalmad/dashboard', fn() => view('dashboard'))->name('dashboard');

    // routes pour les patients

    Route::get('cabinet-majda-bouzalmad/patients', [PatientController::class, 'index'])->name('indexPatients');
    Route::post('cabinet-majda-bouzalmad/add-patient', [PatientController::class, 'store'])->name('addPatient');
    Route::put('cabinet-majda-bouzalmad/update-patient', [PatientController::class, 'update'])->name('updatePatient');
    Route::delete('cabinet-majda-bouzalmad/delete-patient/{id}', [PatientController::class, 'destroy'])->name('deletePatient');

    //  routes pour les rendez-vous

    Route::get('cabinet-majda-bouzalmad/rendezvous', [RendezVousController::class, 'index'])->name('indexRDV');
    Route::post('cabinet-majda-bouzalmad/rendezvous/store', [RendezVousController::class, 'store'])->name('storeRDV');
    Route::delete('cabinet-majda-bouzalmad/rendezvous/destroy', [RendezVousController::class, 'destroy'])->name('DeleteRDV');
    Route::put('cabinet-majda-bouzalmad/rendezvous/update', [RendezVousController::class, 'update'])->name('updateRDV');
    Route::post('cabinet-majda-bouzalmad/rendezvous/confirm', [RendezVousController::class, 'confirm'])->name('ConfirmRDV');
    Route::post('cabinet-majda-bouzalmad/rendezvous/cancel', [RendezVousController::class, 'cancel'])->name('CancelRDV');


    // routes pour les soins dentaires
    Route::get('cabinet-majda-bouzalmad/SoinDentaire/{id}', [SoinDentaireController::class, 'index'])->name('SoinDentaireIndex');
    Route::post('cabinet-majda-bouzalmad/SoinDentaire/store', [SoinDentaireController::class, 'store'])->name('SoinDentaireStore');
    Route::put('cabinet-majda-bouzalmad/SoinDentaire/update', [SoinDentaireController::class, 'update'])->name('SoinDentaireUpdate');
    Route::delete('cabinet-majda-bouzalmad/SoinDentaire/destroy/{id}', [SoinDentaireController::class, 'destroy'])->name('SoinDentaireDestroy');

    // routes pour les seances de soin 
    Route::get('cabinet-majda-bouzalmad/SoinDentaire/seanceSoin/{id}', [SeanceController::class, 'index'])->name('seanceSoinIndex');
    Route::post('cabinet-majda-bouzalmad/SoinDentaire/seanceSoin/store', [SeanceController::class, 'store'])->name('seanceSoinStore');
    Route::put('cabinet-majda-bouzalmad/SoinDentaire/seanceSoin/update', [SeanceController::class, 'update'])->name('seanceSoinUpdate');
    Route::delete('cabinet-majda-bouzalmad/SoinDentaire/seanceSoin/destroy/{id}', [SeanceController::class, 'destroy'])->name('seanceSoinDestroy');

    // routes pour les factures
    Route::get('cabinet-majda-bouzalmad/factures', [FactureController::class, 'index'])->name('indexFactures');
    Route::post('cabinet-majda-bouzalmad/factures/store', [FactureController::class, 'store'])->name('storeFacture');
    Route::get('cabinet-majda-bouzalmad/factures/edit/{id}', [FactureController::class, 'edit'])->name('editFacture');
    Route::put('cabinet-majda-bouzalmad/factures/update/{id}', [FactureController::class, 'update'])->name('updateFacture');
    Route::get('cabinet-majda-bouzalmad/factures/show/{id}', [FactureController::class, 'show'])->name('showFacture');
    Route::get('cabinet-majda-bouzalmad/factures/pdf/{id}', [FactureController::class, 'exportFacturePdf'])->name('exportFacturePdf');
    Route::delete('cabinet-majda-bouzalmad/factures/destroy/{id}', [FactureController::class, 'destroy'])->name('deleteFacture');

    // routes pour les paiements 

    Route::get('cabinet-majda-bouzalmad/paiements', [PaiementController::class, 'index'])->name('indexPaiements');
    Route::post('cabinet-majda-bouzalmad/paiements/store', [PaiementController::class, 'store'])->name('storePaiement');
    Route::put('cabinet-majda-bouzalmad/paiements/update/{id}', [PaiementController::class, 'update'])->name('updatePaiement');
    Route::get('cabinet-majda-bouzalmad/paiements/show/{id}', [PaiementController::class, 'show'])->name('showPaiement');
    Route::delete('cabinet-majda-bouzalmad/paiements/destroy/{id}', [PaiementController::class, 'destroy'])->name('deletePaiement');


    // route pour ordonnance

    Route::get('cabinet-majda-bouzalmad/ordonnance/', [MedicamentController::class, 'index'])->name('ordonnanceIndex');
    Route::post('cabinet-majda-bouzalmad/ordonnance/store', [MedicamentController::class, 'store'])->name('storeOrdonnance');
    Route::put('cabinet-majda-bouzalmad/ordonnance/update/{id}', [MedicamentController::class, 'update'])->name('updateOrdonnance');
    Route::delete('cabinet-majda-bouzalmad/ordonnance/destroy/{id}', [MedicamentController::class, 'destroy'])->name('deleteOrdonnance');
});


require __DIR__ . '/auth.php';
