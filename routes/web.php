<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\EmpruntController;


use Illuminate\Http\Request;

Route::get('/', function () {
    return view('register');
});


Route::resources([
    'login' => AuthController::class,
    'auteurs'=> AuteurController::class,
    'auteur' => AuteurController::class,
    'etudiants' => EtudiantController::class,
    'etudiant' => EtudiantController::class,
    'livres' => LivreController::class,
    'livre' => LivreController::class,
    'emprunts' => EmpruntController::class,
    'emprunt' => EmpruntController::class,
]);

Route::post('/tokens/create', function (Request $request) {
    $token = $request->user()->createToken($request->token_name);
 
    return ['token' => $token->plainTextToken];
});