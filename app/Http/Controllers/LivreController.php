<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livre;

class LivreController extends Controller
{
    public function index() 
    {
        $livres = Livre::all();
        return view('livres', [
            'livres' => $livres
        ]);
    }

    public function store(Request $request)
    {
        $livre = Livre::create($request->all());

        return redirect('/livres');
    }
}
