<?php

namespace App\Http\Controllers;

use App\Models\Pays;
use Illuminate\Http\Request;

class PaysController extends Controller
{
    public function index()
    {
        return response()->json(Pays::all());
    }

    public function show(int $idpays)
    {
        $pays = Pays::findOrFail($idpays);
        return response()->json($pays);
    }
}
