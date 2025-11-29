<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    public function index()
    {
        return response()->json(Cotisation::all());
    }

    public function show(int $idcotisation)
    {
        $cotisation = Cotisation::findOrFail($idcotisation);
        return response()->json($cotisation);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|exists:membres,matricule',
            'idacti' => 'nullable|exists:activites,idacti',
            'type_cotisation_id' => 'nullable|exists:type_cotisations,id',
            'montant' => 'required|numeric|min:0',
            'paye' => 'nullable|numeric|min:0',
            'reste' => 'nullable|numeric|min:0',
            'date_paye' => 'required|date',
        ]);

        $cotisation = Cotisation::create($request->only([
            'matricule',
            'idacti',
            'type_cotisation_id',
            'montant',
            'paye',
            'reste',
            'date_paye'
        ]));

        return response()->json([
            'message' => 'Cotisation ajoutée avec succès',
            'data' => $cotisation
        ], 201);
    }
    
    public function update(Request $request, int $idcotisation)
    {
        $cotisation = Cotisation::findOrFail($idcotisation);
        
        $request->validate([
            'matricule' => 'sometimes|required|exists:membres,matricule',
            'idacti' => 'sometimes|nullable|exists:activites,idacti',
            'type_cotisation_id' => 'sometimes|nullable|exists:type_cotisations,id',
            'montant' => 'sometimes|required|numeric|min:0',
            'paye' => 'sometimes|nullable|numeric|min:0',
            'reste' => 'sometimes|nullable|numeric|min:0',
            'date_paye' => 'sometimes|required|date',
        ]);

        $cotisation->update($request->only([
            'matricule',
            'idacti',
            'type_cotisation_id',
            'montant',
            'paye',
            'reste',
            'date_paye'
        ]));

        return response()->json([
            'message' => 'Cotisation mise à jour',
            'data' => $cotisation
        ]);
    }
    
    public function destroy(int $idcotisation)
    {
        $cotisation = Cotisation::findOrFail($idcotisation);
        $cotisation->delete();

        return response()->json(['message' => 'Cotisation supprimée']);
    }
}
