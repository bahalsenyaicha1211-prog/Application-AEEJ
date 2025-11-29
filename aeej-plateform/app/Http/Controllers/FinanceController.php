<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        return response()->json(Finance::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'idacti' => 'required|exists:activites,idacti',
            'montant' => 'required|numeric|min:0',
            'dateFinancement' => 'required|date',
        ]);

        $finance = Finance::create($request->only(['idacti', 'montant', 'dateFinancement']));

        return response()->json([
            'message' => 'Finance ajoutée avec succès',
            'data' => $finance
        ], 201);
    }

    public function show(int $idfinance)
    {
        $finance = Finance::findOrFail($idfinance);
        return response()->json($finance);
    }

    public function update(Request $request, int $idfinance)
    {
        $finance = Finance::findOrFail($idfinance);

        $request->validate([
            'idacti' => 'sometimes|required|exists:activites,idacti',
            'montant' => 'sometimes|required|numeric|min:0',
            'dateFinancement' => 'sometimes|required|date',
        ]);

        $finance->update($request->only(['idacti','montant','dateFinancement']));
        
        return response()->json([
            'message' => 'Finance mise à jour',
            'data' => $finance
        ]);
    }
    
    public function destroy(int $idfinance)
    {
        $finance = Finance::findOrFail($idfinance);
        $finance->delete();

        return response()->json(['message' => 'Finance supprimée']);
    }
}
    