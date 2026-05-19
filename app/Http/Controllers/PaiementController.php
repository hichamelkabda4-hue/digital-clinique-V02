<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id) {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_facture' => 'required|exists:factures,id',
            'seance' => 'required|exists:seances,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        // Vérifier si un paiement existe déjà pour cette séance
        $exists = DB::table('paiements')
            ->where('id_seance', $validated['seance'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Cette séance a déjà été payée.');
        }

        // Récupérer la facture
        $facture = DB::table('factures')->where('id', $validated['id_facture'])->first();

        if (!$facture) {
            return redirect()->back()->with('error', 'Facture introuvable.');
        }

        // Somme des paiements déjà effectués pour cette facture
        $total_paye = DB::table('paiements')
            ->where('id_facture', $validated['id_facture'])
            ->sum('montant');

        // Vérifier que le paiement ne dépasse pas le montant total de la facture
        if ($total_paye + $validated['montant'] > $facture->montant_total) {
            return redirect()->back()->with('error', 'Le montant payé dépasse le montant total de la facture.');
        }

        // Création du paiement
        $paiement = Paiement::create([
            'id_facture' => $validated['id_facture'],
            'id_seance' => $validated['seance'],
            'montant' => $validated['montant'],
            'date' => $validated['date_paiement'],
        ]);

        if ($paiement) {
            return redirect()->back()->with('success', 'Paiement enregistré avec succès.');
        } else {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'enregistrement du paiement.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Paiement $paiement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paiement $paiement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paiement $paiement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);

        if ($paiement->delete()) {
            return redirect()->back()->with('success', 'Paiement supprimé avec succès.');
        } else {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression du paiement.');
        }
    }
}
