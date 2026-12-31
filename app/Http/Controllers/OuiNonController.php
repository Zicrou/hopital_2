<?php

namespace App\Http\Controllers;

use App\Models\OuiNon;
use Illuminate\Http\Request;

class OuiNonController extends Controller
{
    public function index()
    {
        // Logic to retrieve and display a list of OuiNon records
        $ouiNons = OuiNon::all();

        return view('oui_non.index', compact('ouiNons'));
    }

    public function create()
    {
        // Logic to show a form for creating a new OuiNon record
        return view('oui_non.form', ['ouiNon' => new OuiNon]);
    }

    public function store(Request $request)
    {
        // Logic to store a new OuiNon record
        $data = $request->validate([
            'libelle' => 'required|string|max:3',
        ]);

        OuiNon::create($data);

        return redirect()->route('oui-non.index')->with('success', 'Oui/Non record created successfully.');
    }

    public function show(string $id)
    {
        // Logic to display a specific OuiNon record
        $ouiNon = OuiNon::findOrFail($id);

        return view('oui_non.show', compact('ouiNon'));
    }

    public function edit(string $id)
    {
        // Logic to show a form for editing a specific OuiNon record
        $ouiNon = OuiNon::findOrFail($id);

        return view('oui_non.form', compact('ouiNon'));
    }

    public function update(Request $request, string $id)
    {
        // Logic to update a specific OuiNon record
        $data = $request->validate([
            'libelle' => 'required|string|max:3',
        ]);

        $ouiNon = OuiNon::findOrFail($id);
        $ouiNon->update($data);

        return redirect()->route('oui-non.index')->with('success', 'Oui/Non record updated successfully.');
    }
}
