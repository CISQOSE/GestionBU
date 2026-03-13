<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Etudiant;

class EmpruntController extends Controller
{
    public function index()
    {
        $emprunts = Emprunt::with(['livre','etudiant'])->get();
        $livres = Livre::all();
        $etudiants = Etudiant::all();

        return view('empruntCRUD/emprunts', [
            'emprunts' => $emprunts,
            'livres' => $livres,
            'etudiants' => $etudiants
        ]);
    }

    public function store(Request $request)
    {
        Emprunt::create($request->all());

        return redirect('empruntCRUD/emprunts');
    }
}