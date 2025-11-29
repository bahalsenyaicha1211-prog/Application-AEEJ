<?php

namespace App\Http\Controllers;

use App\Models\Bureau;
use Illuminate\Http\Request;

class BureauController extends Controller
{
    public function index()
    {
        return response()->json(Bureau::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' =>'required|exists:membres,matricule',
            'poste' => 'required',
            'annee_fonction' => 'nullable|integer|min:1900|max:2100',
        ]);

        $bureau = Bureau::create($request->only(['matricule', 'poste', 'annee_fonction']));

        return response()->json([
            "message" => "Responsable ajouté avec succès",
            "data" => $bureau
        ], 201);
    }

    public function show(int $idposte)
    {
        $bureau = Bureau::findOrFail($idposte);
        return response()->json($bureau);
    }


    public function update(Request $request, int $idposte)
    {
        $bureau = Bureau::findOrFail($idposte);
        
        $request->validate([
            'matricule' => 'sometimes|required|exists:membres,matricule',
            'poste' => 'sometimes|required',
            'annee_fonction' => 'sometimes|nullable|integer|min:1900|max:2100',
        ]);
        
        $bureau->update($request->only(['matricule', 'poste', 'annee_fonction']));


        return response()->json([
            "message" => "Poste mis à jour",
            "data" => $bureau
        ]);
    }

    public function destroy(int $idposte)
    {
        $bureau = Bureau::findOrFail($idposte);
        $bureau->delete();

        return response()->json(["message" => "Membre du bureau supprimé"]);
    }
}
