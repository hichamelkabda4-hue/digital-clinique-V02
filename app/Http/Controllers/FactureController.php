<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\SoinDentaire;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;
use \Mpdf\Mpdf;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $factures = DB::table('factures')
            ->join('soin_dentaires', 'factures.id_soin_dentaire', '=', 'soin_dentaires.id')
            ->join('actes', 'actes.id', '=', 'soin_dentaires.id_acte')
            ->join('patients', 'soin_dentaires.id_patient', '=', 'patients.id')
            ->leftJoin('paiements', 'paiements.id_facture', '=', 'factures.id')
            ->select(
                'factures.id',
                'factures.id_soin_dentaire',
                'factures.montant_total',
                'factures.created_at',
                'factures.updated_at',

                'patients.nom as patient_nom',
                'patients.prenom as patient_prenom',

                'actes.nom as acte_nom',

                DB::raw('COALESCE(SUM(paiements.montant),0) as total_paye'),

                DB::raw("
            CASE 
                WHEN COALESCE(SUM(paiements.montant),0) < factures.montant_total 
                THEN 'impayée'
                ELSE 'payée'
            END as statut
        ")
            )
            ->groupBy(
                'factures.id',
                'factures.montant_total',
                'factures.created_at',
                'factures.updated_at',
                'factures.id_soin_dentaire',
                'factures.date',
                'patients.nom',
                'patients.prenom',
                'actes.nom'
            )
            ->get();

        return view('pages.factures.index', compact('factures'));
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
            'id_soin_dentaire' => 'required|exists:soin_dentaires,id',
            'montant_paye' => 'required|numeric|min:0',
            'date_facture' => 'required|date',
        ], [
            'id_soin_dentaire.required' => 'Le soin dentaire est obligatoire.',
            'montant_paye.required' => 'Le montant est obligatoire.',
            'date_facture.required' => 'La date de la facture est obligatoire.',
        ]);
        if (Facture::where('id_soin_dentaire', $validated['id_soin_dentaire'])->exists()) {
            return redirect()->back()->with('error', 'Une facture existe déjà pour ce soin dentaire.');
        }

        $facture = Facture::create([
            'id_soin_dentaire' => $validated['id_soin_dentaire'],
            'montant_total' => $validated['montant_paye'],
            'date' => $validated['date_facture'],
        ]);
        if ($facture) {
            return redirect()->route('indexFactures')->with('success', 'Facture créée avec succès.');
        } else {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création de la facture.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $patient = DB::table('factures as f')
            ->join('soin_dentaires as s', 'f.id_soin_dentaire', '=', 's.id')
            ->join('patients as p', 's.id_patient', '=', 'p.id')
            ->where('f.id', $id)
            ->select('p.*')
            ->first();
        $facture = DB::table('factures as f')
            ->join('soin_dentaires as s', 'f.id_soin_dentaire', '=', 's.id')
            ->join('actes as a', 's.id_acte', '=', 'a.id')
            ->leftJoin(DB::raw('(SELECT id_facture, SUM(montant) as total_paye FROM paiements GROUP BY id_facture) as p'), 'p.id_facture', '=', 'f.id')
            ->where('f.id', $id)
            ->select(
                'f.*',
                'a.nom as acte_nom',
                DB::raw('COALESCE(p.total_paye, 0) as total_paye'),
                DB::raw("
            CASE 
                WHEN COALESCE(p.total_paye, 0) < f.montant_total 
                THEN 'impayée'
                ELSE 'payée'
            END as statut
        ")
            )
            ->first();
        $paiements = DB::table('paiements')
            ->join('seances', 'paiements.id_seance', '=', 'seances.id')
            ->where('id_facture', $id)
            ->select('paiements.*', 'seances.numero as numero_seance','seances.id as seance_id')

            ->get();
        $seances = DB::table('seances as s')
            ->join('factures as f', 'f.id_soin_dentaire', '=', 's.id_soin_dentaire')
            ->leftJoin('paiements as p', function ($join) use ($id) {
                $join->on('p.id_seance', '=', 's.id')
                    ->where('p.id_facture', '=', $id);
            })
            ->where('f.id', $id) // facture donnée
            ->whereNull('p.id_seance') // ✅ pas encore payée
            ->select('s.*')
            ->get();
        return view("pages.paiements.index", compact("patient", "facture", "paiements", "seances"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facture $facture)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facture $facture)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facture $facture)
    {
        //
    }
    public function chercherSoinDentaireFacture($id)
    {;
        $soins = DB::table('soin_dentaires as s')
            ->leftJoin('factures as f', 'f.id_soin_dentaire', '=', 's.id')
            ->join('actes as a', 's.id_acte', '=', 'a.id')
            ->where('s.id_patient', $id)
            ->whereNull('f.id')
            ->select('s.*', 'a.nom', 'a.prix')
            ->get();

        return response()->json($soins);
    }

    /**
     * Télécharger la facture en format PDF.
     */




    public function exportFacturePdf($id)
    {
        $facture = DB::table('factures')
            ->join('soin_dentaires', 'soin_dentaires.id', '=', 'factures.id_soin_dentaire')
            ->join('patients', 'patients.id', '=', 'soin_dentaires.id_patient')
            ->join('actes', 'actes.id', '=', 'soin_dentaires.id_acte')
            ->select(
                'factures.*',
                'patients.nom as p_nom',
                'patients.prenom as p_prenom',
                'patients.dateN as p_dateN',
                'patients.cin as p_cin',
                'actes.nom as act_nom'
            )
            ->where('factures.id', $id)
            ->first();

        if (!$facture) abort(404, 'Facture non trouvée.');

        return response()->json($facture);
    }
}
