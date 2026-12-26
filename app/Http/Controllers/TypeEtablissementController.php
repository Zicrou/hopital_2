<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeEtablissement;

class TypeEtablissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $type_etablissements = TypeEtablissement::all();
        return view('type_etablissements.index', [
            'type_etablissements' => $type_etablissements
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('type_etablissements.form', [
            'type_etablissement' => new TypeEtablissement()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        TypeEtablissement::create($request->only('nom'));
        return redirect()->route('type-etablissements.index')->with('success', 'Type d\'établissement créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $type_etablissement = TypeEtablissement::findOrFail($id);
        return view('type_etablissements.form', [
            'type_etablissement' => $type_etablissement
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            ]);

            $type_etablissement = TypeEtablissement::findOrFail($id);
        $type_etablissement->update($request->only('nom'));
        return redirect()->route('type-etablissements.index')->with('success', 'Type d\'établissement mis à jour avec succès.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
