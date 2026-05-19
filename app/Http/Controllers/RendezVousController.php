<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = Carbon::today();

        $days = [];
        for ($i = 0; $i < 6; $i++) {
            $days[] = $today->copy()->addDays($i);
        }

        $rdvs = DB::table('rendez_vous')
            ->join('actes', 'actes.id', '=', 'rendez_vous.id_acte')
            ->join('times', 'times.id', '=', 'rendez_vous.id_time')
            ->select(
                'rendez_vous.*',
                'times.heure',
                'actes.nom as acte_nom',
                'actes.id as acte_id',
                'actes.couleur'
            )
            ->get();

        return view('pages.rendez_vous.index', compact('rdvs', 'days'));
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
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'date'      => 'required|date',
            'acte'  => 'required|exists:actes,id',
            'heure' => 'required|exists:times,id',
        ]);

        DB::table('rendez_vous')->insert([
            'id_patient' => null, // si tu ne gères pas encore les patients
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'telephone'  => $request->telephone,
            'date'       => $request->date,
            'id_time'    => $request->heure,   // id du créneau
            'id_acte'    => $request->acte,    // id de l'acte
            'id_patient' => null,
            'nom'        => $validated['nom'],
            'prenom'     => $validated['prenom'],
            'telephone'  => $validated['telephone'],
            'date'       => $validated['date'],
            'id_time'    => $validated['heure'],
            'id_acte'    => $validated['acte'],
            'statut'     => 'en attente',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Rendez-vous ajouté');
    }
    /**
     * Display the specified resource.
     */
    public function show(RendezVous $rendezVous)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RendezVous $rendezVous)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        
        $validated = $request->validate([
            'rdv_id'    => 'required|integer',
            'acte'  => 'required|exists:actes,id',
            'heure' => 'required|exists:times,id',
            'date'  => 'required|date',
            'nom'   => 'required|string|max:255',
            'prenom'=> 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'statut' => 'required|in:en attente,confirmé,annulé',
        ]);


        
        DB::table('rendez_vous')->where('id', $validated['rdv_id'])->update([
            'nom'        => $validated['nom'],
            'prenom'     => $validated['prenom'],
            'telephone'  => $validated['telephone'],
            'date'       => $validated['date'],
            'id_time'    => $validated['heure'],
            'id_acte'    => $validated['acte'],
            'statut'     => $validated['statut'],
            'updated_at' => now(),
        ]);
       
        return redirect()->back()->with('success', 'Rendez-vous mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $rdvId = $request->input('rdv_id');
        if (!$rdvId) {
            return redirect()->back()->with(['error' => 'ID du rendez-vous manquant']);
        }
        DB::table('rendez_vous')->where('id', $rdvId)->delete();
        $request->validate(['rdv_id' => 'required|exists:rendez_vous,id']);
        
        DB::table('rendez_vous')
            ->where('id', $request->input('rdv_id'))
            ->delete();

        return redirect()->back()->with(['success' => 'Rendez-vous supprimé']);
    }

    /**
     * Confirm the specified resource in storage.
     */
    public function confirm(Request $request)
    {
        $rdvId = $request->input('rdv_id');
        if (!$rdvId) {
            return redirect()->back()->with(['error' => 'ID du rendez-vous manquant']);
        }
        DB::table('rendez_vous')->where('id', $rdvId)->update(['statut' => 'confirmé']);
        $request->validate(['rdv_id' => 'required|exists:rendez_vous,id']);

        DB::table('rendez_vous')
            ->where('id', $request->input('rdv_id'))
            ->update(['statut' => 'confirmé', 'updated_at' => now()]);

        return redirect()->back()->with(['success' => 'Rendez-vous confirmé']);
    }

    /**
     * Cancel the specified resource in storage.
     */
    public function cancel(Request $request)
    {
        $rdvId = $request->input('rdv_id');
        if (!$rdvId) {
            return redirect()->back()->with(['error' => 'ID du rendez-vous manquant']);
        }
        DB::table('rendez_vous')->where('id', $rdvId)->update(['statut' => 'annulé']);
        $request->validate(['rdv_id' => 'required|exists:rendez_vous,id']);

        DB::table('rendez_vous')
            ->where('id', $request->input('rdv_id'))
            ->update(['statut' => 'annulé', 'updated_at' => now()]);

        return redirect()->back()->with(['success' => 'Rendez-vous annulé']);
    }

    /**
     * Get available time slots for a specific date.
     */
    public function rdvLibre(Request $request)
    {
        $date = $request->input('date'); // Exemple : '2026-03-04'

        if (!$date) {
            return response()->json(['error' => 'Date obligatoire'], 422);
        }

        // Récupérer tous les créneaux horaires
        $timeSlots = \App\Models\Time::all(); // id, heure
        // Récupérer les RDV déjà réservés ce jour
        $reserved = DB::table('rendez_vous')->where('date', $date)
            ->pluck('id_time') // on prend l'id_time déjà réservé
            ->toArray();

        // Filtrer les créneaux disponibles
        $available = $timeSlots->filter(function ($slot) use ($reserved) {
            return !in_array($slot->id, $reserved);
        })->values(); // reset keys

        return response()->json([
            'date' => $date,
            'available_slots' => $available, // array d'objets id + heure
            'reserved_slots'  => $reserved,  // id_time réservé
        ]);
    }
}
