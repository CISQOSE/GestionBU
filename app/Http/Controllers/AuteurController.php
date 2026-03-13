<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auteur;

class AuteurController extends Controller
{
    public function index() 
    {
        $auteurs = Auteur::all();
        return view('auteurCRUD/auteurs', [
            'auteurs' => $auteurs
        ]);
    }
    
    public function store(Request $request)
        {
            $auteur = Auteur::create($request->all());
    
            return redirect('auteurCRUD/auteurs');
        }
}
