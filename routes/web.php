<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\EmpruntController;


use Illuminate\Http\Request;

Route::get('/', function () {
    return view('index');
});

route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/home', function () {
    return view('home');
})->name('home');
Route::post('/home', [AuthController::class, 'home'])->name('home');


Route::resources([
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