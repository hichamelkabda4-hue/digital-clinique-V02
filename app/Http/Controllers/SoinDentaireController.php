<?php

namespace App\Http\Controllers;

use App\Models\SoinDentaire;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SoinDentaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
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
            ->where('soin_dentaires.id_patient', $id)
            ->orderBy('soin_dentaires.date', 'desc')
            ->get();
        $patient = DB::table('patients')->where('id', $id)->first();
        $dents = DB::table('dents')->get();
        $actes = DB::table('actes')->get();
        return view('pages.soin_dentaire.index', compact('soinsDentaires', 'patient', 'dents', 'actes'));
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
            'id_patient' => 'required|exists:patients,id',
            'id_acte'    => 'required|exists:actes,id',
            'id_dent'    => 'nullable|exists:dents,id',
            'date'       => 'required|date',
            'remarque'       => 'nullable|string',
        ]);

        SoinDentaire::create($validated);

        return redirect()->route('SoinDentaireIndex', $validated['id_patient'])->with('success', 'Soin dentaire ajouté avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(SoinDentaire $soinDentaire)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SoinDentaire $soinDentaire)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'soin_id' => 'required|integer',
            'id_patient' => 'required|exists:patients,id',
            'id_acte'    => 'required|exists:actes,id',
            'id_dent'    => 'nullable|exists:dents,id',
            'date'       => 'required|date',
            'remarque'       => 'nullable|string',
        ]);
        DB::table('soin_dentaires')->where('id', $validated['soin_id'])->update([
            'id_patient' => $validated['id_patient'],
            'id_acte'    => $validated['id_acte'],
            'id_dent'    => $validated['id_dent'],
            'date'       => $validated['date'],
            'remarque'       => $validated['remarque'],
        ]);

        return redirect()->route('SoinDentaireIndex', $request->id_patient)->with('success', 'Soin dentaire modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $soinDentaire = SoinDentaire::findOrFail($id);
        $soinDentaire->delete();
        return redirect()->back()->with('success', 'Soin dentaire supprimé avec succès.');
    }
     public function ordonnance()
    {

        return view('pages.ordonnance');
    }

}
