<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all();
        return view('pages.patients.index', compact('patients'));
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
        $validatedData = $request->validate(

            // 🔹 Règles
            [
                'nom'       => 'required|string|max:255',
                'prenom'    => 'required|string|max:255',
                'cin'       => 'nullable|string|max:255|unique:patients,cin',
                'dateN'     => 'required|date',
                'telephone' => 'nullable|string|max:255',
                'adresse'   => 'nullable|string|max:255',
                'email'     => 'nullable|email|max:255',
                'sexe'      => 'required|in:Homme,Femme',
            ],

            // 🔹 Messages personnalisés
            [
                'nom.required'        => 'Le nom est obligatoire.',
                'nom.string'          => 'Le nom doit être un texte.',
                'nom.max'             => 'Le nom ne doit pas dépasser 255 caractères.',

                'prenom.required'     => 'Le prénom est obligatoire.',
                'prenom.string'       => 'Le prénom doit être un texte.',
                'prenom.max'          => 'Le prénom ne doit pas dépasser 255 caractères.',

                'cin.unique'          => 'Ce CIN existe déjà.',
                'cin.max'             => 'Le CIN ne doit pas dépasser 255 caractères.',

                'dateN.required'      => 'La date de naissance est obligatoire.',
                'dateN.date'          => 'La date de naissance n’est pas valide.',

                'email.email'         => 'Format email invalide.',
                'email.max'           => 'L’email ne doit pas dépasser 255 caractères.',
                'sexe.required'      => 'Le sexe est obligatoire.',
                'sexe.in'            => 'Le sexe n’est pas valide.',
            ]
        );
        if (empty($validatedData['cin'])) {
            $validatedData['cin'] = strtoupper(Str::random(8));
        }

        // Création du patient
        Patient::create($validatedData);

        // Si CIN vide → on met ID


        return redirect()->back()->with('success', 'Patient ajouté avec succès ✅');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validatedData = $request->validate(

            // 🔹 Règles
            [
                'nom'       => 'required|string|max:255',
                'prenom'    => 'required|string|max:255',
                'cin'       => 'nullable|string|max:255|unique:patients,cin,' . $request->id,
                'dateN'     => 'required|date',
                'telephone' => 'nullable|string|max:255',
                'adresse'   => 'nullable|string|max:255',
                'email'     => 'nullable|email|max:255',
                'sexe'      => 'required|in:Homme,Femme',
            ],

            // 🔹 Messages personnalisés
            [
                'nom.required'        => 'Le nom est obligatoire.',
                'nom.string'          => 'Le nom doit être un texte.',
                'nom.max'             => 'Le nom ne doit pas dépasser 255 caractères.',

                'prenom.required'     => 'Le prénom est obligatoire.',
                'prenom.string'       => 'Le prénom doit être un texte.',
                'prenom.max'          => 'Le prénom ne doit pas dépasser 255 caractères.',

                'cin.unique'          => 'Ce CIN existe déjà.',
                'cin.max'             => 'Le CIN ne doit pas dépasser 255 caractères.',

                'dateN.required'      => 'La date de naissance est obligatoire.',
                'dateN.date'          => 'La date de naissance n’est pas valide.',

                'email.email'         => 'Format email invalide.',
                'email.max'           => 'L’email ne doit pas dépasser 255 caractères.',
                'sexe.required'      => 'Le sexe est obligatoire.',
                'sexe.in'            => 'Le sexe n’est pas valide.',
            ]
        );

        // Si le CIN est vidé lors de la modification, on en génère un nouveau
        if (empty($validatedData['cin'])) {
            $validatedData['cin'] = strtoupper(Str::random(8));
        }

        // Mise à jour du patient
        $patient = Patient::findOrFail($request->id);
        $patient->update($validatedData);

        return redirect()->back()->with('success', 'Patient mis à jour avec succès ✅');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->back()->with('success', 'Patient supprimé avec succès ✅');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $patients = Patient::where('nom', 'like', "%{$query}%")
            ->orWhere('prenom', 'like', "%{$query}%")
            ->orWhere('telephone', 'like', "%{$query}%")
            ->orWhere('cin', 'like', "%{$query}%")
            ->orWhere('dateN', 'like', "%{$query}%")
            ->orWhere('adresse', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->take(20)
            ->get(['id', 'nom', 'prenom', 'telephone', 'cin', 'dateN']); // renvoie les champs supplémentaires

        return response()->json($patients);
    }
}
