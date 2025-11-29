<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    public function index()
    {
        return response()->json(Membre::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:membres',
            'nom' => 'required',
            'prenom' => 'required',
            'sexe' => 'required',
            'promotion' => 'required',
            'iddep' => 'required|exists:departements,iddep',
            'adresse' => 'nullable',
            'telephone'=>'required',
            'email' => 'required|email|unique:membres,email',
            'idpays' => 'required|exists:pays,idpays',
        ]);

        $membre = Membre::create(
            $request->only([
                'matricule','nom','prenom','sexe',
                'iddep','idpays','promotion','adresse',
                'telephone','email'
            ])
        );

        return response()->json([
            "message" => "Membre ajouté avec succès",
            "data" => $membre
        ], 201);
    }

    public function show(string $matricule)
    {
        $membre = Membre::where('matricule', $matricule)->firstOrFail();
        return response()->json($membre);
    }

    public function update(Request $request, string $matricule)
    {
        $membre = Membre::where('matricule', $matricule)->firstOrFail();
        $membre->update(
            $request->only([
                'nom','prenom','sexe',
                'iddep','idpays','promotion','adresse',
                'telephone','email'
            ])
         );

        return response()->json([
            "message" => "Membre mis à jour",
            "data" => $membre
        ]);
    }

    public function destroy(string $matricule)
    {
        $membre = Membre::where('matricule', $matricule)->firstOrFail();
        $membre->delete();

        return response()->json(["message" => "Membre supprimé"]);
    }
}
