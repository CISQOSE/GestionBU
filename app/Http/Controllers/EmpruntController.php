<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Emprunt;

class EmpruntController extends Controller
{
    public function index() 
    {
        $emprunts = Emprunt::all();
        return view('emprunts', [
            'emprunts' => $emprunts
        ]);
    }

    public function store(Request $request)
    {
        $emprunt = Emprunt::create($request->all());

        return redirect('/emprunts');
    }

}
