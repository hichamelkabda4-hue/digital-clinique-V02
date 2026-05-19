<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ActeController;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\RendezVousController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('cabinet-majda-bouzalmad/patients/search', [PatientController::class, 'search'])->name('patients.search');
Route::get('cabinet-majda-bouzalmad/actes', [ActeController::class, 'index'])->name('indexActes');
Route::get('cabinet-majda-bouzalmad/time', [TimeController::class, 'index'])->name('indexTimes');
Route::get('cabinet-majda-bouzalmad/SoinDentaireFacture/{id}', [FactureController::class, 'chercherSoinDentaireFacture'])->name('chercherSoinDentaireFacture');
Route::get('cabinet-majda-bouzalmad/rdv-libre', [RendezVousController::class, 'rdvLibre'])->name('rdvLibre');