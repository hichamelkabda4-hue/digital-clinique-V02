<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use function Symfony\Component\String\s;

class SeanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $ID_PATIENT = DB::table('soin_dentaires')->where('id', $id)->pluck('id_patient')->first();
        $patient = DB::table('patients')->where('id', $ID_PATIENT)->first();
        $soinsDentaires = DB::table('soin_dentaires')
            ->leftJoin('dents', 'soin_dentaires.id_dent', '=', 'dents.id')
            ->leftJoin('actes', 'soin_dentaires.id_acte', '=', 'actes.id')
            ->select(
                'soin_dentaires.*',
                'dents.numero',
                'actes.nom as acte_nom',
                'actes.prix',
                'actes.couleur'
            )
            ->where('soin_dentaires.id', $id)
            ->orderBy('soin_dentaires.date', 'desc')
            ->get();
        $seances = Seance::where('id_soin_dentaire', $id)
            ->orderBy('date', 'asc')
            ->get();
        $dents = DB::table('dents')->get();
        $actes = DB::table('actes')->get();
        $acte_acc = DB::table('soin_dentaires')
            ->leftJoin('dents', 'soin_dentaires.id_dent', '=', 'dents.id')
            ->leftJoin('actes', 'soin_dentaires.id_acte', '=', 'actes.id')
            ->select(
                'soin_dentaires.*',
                'dents.numero',
                'actes.nom as acte_nom',
                'actes.prix',
                'actes.couleur'
            )
            ->where('soin_dentaires.id', $id)
            ->first();

        return view('pages.seance_soin_dentaire.index', compact('patient', 'soinsDentaires', 'seances', 'dents', 'actes', 'acte_acc'));
    }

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
            'id_soin_dentaire' => 'required|integer',
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
        ]);
        $maxSeance = Seance::where('id_soin_dentaire', $request->id_soin_dentaire)->orderBy('numero', 'desc')->first();
        $numeroSeance = $maxSeance ? $maxSeance->numero + 1 : 1;
        // Création de la séance
        $seance = Seance::create([
            'id_soin_dentaire' => $validated['id_soin_dentaire'],
            'date' => $validated['date'],
            'notes' => $validated['notes'],
            'numero' => $numeroSeance,
        ]);

        return redirect()->route('seanceSoinIndex', $request->id_soin_dentaire)->with('success', 'Séance ajoutée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Seance $seance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Seance $seance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'seance_id' => 'required|integer',
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
        ]);
        $id_soin_dentaire = DB::table('seances')
            ->where('id', $request->seance_id)
            ->pluck('id_soin_dentaire')
            ->first();
        // Mise à jour de la séance
        $seance = Seance::findOrFail($request->seance_id);

        $seance->update($validated);

        return redirect()->route('seanceSoinIndex', $id_soin_dentaire)->with('success', 'Séance mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $seance = Seance::where('id', $id)->first();
        $ID_PATIENT = DB::table('seances')
            ->where('id', $id)->pluck('id_soin_dentaire')->first();

        $seance->delete();
        return redirect()->route('seanceSoinIndex', $ID_PATIENT)->with('success', 'Séance supprimée avec succès.');
    }
}
