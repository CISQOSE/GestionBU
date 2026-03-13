<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livre;
use App\Models\Auteur;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::with('auteur')->get();
        $auteurs = Auteur::all();

        return view('livreCRUD/livres', [
            'livres' => $livres,
            'auteurs' => $auteurs
        ]);
    }

    public function store(Request $request)
    {
        Livre::create($request->all());

        return redirect('livreCRUD/livres');
    }
}