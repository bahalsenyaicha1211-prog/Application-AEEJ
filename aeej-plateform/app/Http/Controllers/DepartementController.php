<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index()
    {
        return response()->json(Departement::all());
    }

    public function show(string $iddep)
    {
        $departement = Departement::where('iddep', $iddep)->firstOrFail();
        return response()->json($departement);
    }
}
