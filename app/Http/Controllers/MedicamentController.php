<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use Illuminate\Http\Request;

class MedicamentController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::all();
        return view('pages.ordonnance.ordonnance',compact('medicaments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nom_medicament' => 'required',
            'dosage'        => 'required',
            'unite'         => 'required',
            'quantite'      => 'required',
            'jours'         => 'required',
            'cp'            => 'required',
            'matinPosologie' => 'nullable',
            'midiPosologie'  => 'nullable',
            'soirPosologie'  => 'nullable',

        ]);

        // ================= POSOLOGIE =================
        $posologie = [
            'matin' => $request->matinPosologie ?? null,
            'midi'  => $request->midiPosologie ?? null,
            'soir'  => $request->soirPosologie ?? null,
        ];

        // ================= CREATE OR UPDATE =================
        $medicament = Medicament::create(
            [
                'Nom_medicament' => $request->nom_medicament,
                'Dosage'     => $request->dosage,
                'Unite'      => $request->unite,
                'Quantite'   => $request->quantite,
                'Jours'      => $request->jours,
                'Comprimes'  => $request->cp,

                // JSON POSOLOGIE
                'Posologie'  => json_encode($posologie),
            ]
        );

        return back()->with('success', 'Médicament ajouté avec succès !');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_medicament' => 'required',
            'dosage'        => 'required',
            'unite'         => 'required',
            'quantite'      => 'required',
            'jours'         => 'required',
            'cp'            => 'required',
            'matinPosologie' => 'nullable',
            'midiPosologie'  => 'nullable',
            'soirPosologie'  => 'nullable',

        ]);

        // ================= POSOLOGIE =================
        $posologie = [
            'matin' => $request->matinPosologie ?? null,
            'midi'  => $request->midiPosologie ?? null,
            'soir'  => $request->soirPosologie ?? null,
        ];

        // ================= UPDATE =================
        $medicament = Medicament::findOrFail($id);
        $medicament->update(
            [
                'Nom_medicament' => $request->nom_medicament,
                'Dosage'     => $request->dosage,
                'Unite'      => $request->unite,
                'Quantite'   => $request->quantite,
                'Jours'      => $request->jours,
                'Comprimes'  => $request->cp,

                // JSON POSOLOGIE
                'Posologie'  => json_encode($posologie),
            ]
        );

        return back()->with('success', 'Médicament mis à jour avec succès !');
    }
    public function destroy($id)
    {
        $medicament = Medicament::findOrFail($id);
        $medicament->delete();

        return back()->with('success', 'Médicament supprimé avec succès !');
    }

}
