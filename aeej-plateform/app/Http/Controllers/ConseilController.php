<?php

namespace App\Http\Controllers;

use App\Models\Conseil;
use Illuminate\Http\Request;

class ConseilController extends Controller
{
    public function index()
    {
        return response()->json(Conseil::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|exists:membres,matricule',
            'poste' => 'required|string',
            'date_moni' => 'required|date_format:Y',
        ]);

        $conseil = Conseil::create($request->all());

        return response()->json([
            'message' => 'Membre du conseil ajouté avec succès',
            'data' => $conseil
        ], 201);
    }

    public function show(int $idconseil)
    {
        $conseil = Conseil::findOrFail($idconseil);
        return response()->json($conseil);
    }

    public function update(Request $request, int $idconseil)
    {
        $conseil = Conseil::findOrFail($idconseil);

        $request->validate([
            'matricule' => 'sometimes|required|exists:membres,matricule',
            'poste' => 'sometimes|required|string',
            'date_moni' => 'sometimes|required|date_format:Y',
        ]);

        $conseil->update($request->only(['matricule', 'poste', 'date_moni']));

        return response()->json([
            'message' => 'Conseil mis à jour',
            'data' => $conseil
        ]);
    }

    public function destroy(int $idconseil)
    {
        $conseil = Conseil::findOrFail($idconseil);
        $conseil->delete();

        return response()->json(['message' => 'Membre du conseil supprimé']);
    }
}
