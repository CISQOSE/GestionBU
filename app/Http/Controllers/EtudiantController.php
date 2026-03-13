<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;

class EtudiantController extends Controller
{
    public function index() 
    {
        $etudiants = Etudiant::all();
        return view('etudiantCRUD/etudiants', [
            'etudiants' => $etudiants
        ]);
    }
    
    public function store(Request $request)
        {
            $etudiant = Etudiant::create($request->all());
    
            return redirect('etudiantCRUD/etudiants');
        }
}
