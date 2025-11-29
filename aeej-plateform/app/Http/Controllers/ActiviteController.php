<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function index()
    {
        return response()->json(Activite::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|unique:activites,libelle',
            'categorie' => 'nullable|string',
            'date' => 'required|date',
        ]);

        // Plus sécurisé : on choisit les champs autorisés
        $activite = Activite::create(
            $request->only(['libelle', 'categorie', 'date'])
        );

        return response()->json([
            'message' => 'Activité ajoutée avec succès',
            'data' => $activite
        ], 201);
    }

    public function show(int $idacti)
    {
        $activite = Activite::findOrFail($idacti);
        return response()->json($activite);
    }

    public function update(Request $request, int $idacti)
    {
        $activite = Activite::findOrFail($idacti);

        $request->validate([
           'libelle' => 'sometimes|unique:activites,libelle,' . $idacti . ',idacti',
            'categorie' => 'sometimes|nullable|string',
            'date' => 'sometimes|date',
        ]);

        $activite->update(
            $request->only(['libelle', 'categorie', 'date'])
        );

        return response()->json([
            'message' => 'Activité mise à jour',
            'data' => $activite
        ]);
    }

    public function destroy(int $idacti)
    {
        $activite = Activite::findOrFail($idacti);
        $activite->delete();

        return response()->json(['message' => 'Activité supprimée']);
    }
}
