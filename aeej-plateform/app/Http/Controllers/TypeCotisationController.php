<?php

namespace App\Http\Controllers;

use App\Models\Type_cotisation;
use Illuminate\Http\Request;

class TypeCotisationController extends Controller
{
    public function index()
    {
        return response()->json(Type_cotisation::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|unique:type_cotisations',
            'idacti' => 'required|exists:activites,idacti',
            'montant' => 'required|numeric|min:0',
        ]);

        $type = Type_cotisation::create($request->only(['nom', 'idacti', 'montant']));

        return response()->json([
            "message" => "Type de cotisation ajouté avec succès",
            "data" => $type
        ], 201);
    }

    public function show(int $id)
    {
        $type = Type_cotisation::findOrFail($id);
        return response()->json($type);
    }

    public function update(Request $request, int $id)
    {
        $type = Type_cotisation::findOrFail($id);
        
        $request->validate([
            'nom' => 'sometimes|required|unique:type_cotisations,nom,' . $id,
            'idacti' => 'sometimes|required|exists:activites,idacti',
            'montant' => 'sometimes|required|numeric|min:0',
        ]);
        
        $type->update($request->only(['nom', 'idacti', 'montant']));

        return response()->json([
            "message" => "Type de cotisation mis à jour",
            "data" => $type
        ]);
    }
 //
    public function destroy(int $id)
    {
        $type = Type_cotisation::findOrFail($id);
        $type->delete();

        return response()->json(["message" => "Type de cotisation supprimé"]);
    }
}
