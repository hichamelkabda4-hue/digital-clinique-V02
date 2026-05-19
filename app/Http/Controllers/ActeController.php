<?php

namespace App\Http\Controllers;

use App\Models\Acte;
use Illuminate\Http\Request;

class ActeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retourne tous les actes
        $actes = Acte::all(['id', 'nom', 'prix',  'couleur']);
        return response()->json($actes);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Acte $acte)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Acte $acte)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Acte $acte)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Acte $acte)
    {
        //
    }
}
