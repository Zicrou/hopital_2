<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultationPreNataleRequest;
use App\Models\ConsultationPreNatale;
use App\Models\OuiNon;

class ConsultationPreNataleController extends Controller
{
    public function index()
    {
        $cpns = ConsultationPreNatale::all();

        return view('consultation_pre_natale.index', compact('cpns'));
    }

    public function create()
    {
        $ouiNon = OuiNon::all();

        return view('consultation_pre_natale.form', [
            'cpn' => new ConsultationPreNatale,
            'ouiNon' => $ouiNon->pluck('libelle', 'id'),
        ]);
    }

    public function store(ConsultationPreNataleRequest $request)
    {
        ConsultationPreNatale::create($request->validated());

        return redirect()->route('cpn.index')->with('success', 'Consultation prénatale créée avec succès.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $cpn = ConsultationPreNatale::findOrFail($id);

        return view('consultation_pre_natale.form', [
            'cpn' => $cpn,
        ]);
    }

    public function update(ConsultationPreNataleRequest $request, string $id)
    {
        $cpn = ConsultationPreNatale::findOrFail($id);
        $cpn->update($request->validated());

        return redirect()->route('cpn.index')->with('success', 'Consultation prénatale mise à jour avec succès.');
    }
}
