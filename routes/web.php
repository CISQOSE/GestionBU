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
})->name('index');


// LOGIN
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);


// REGISTER
Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);


// ROUTES PROTEGEES
Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::get('/logout', [AuthController::class, 'logout']);

    Route::resources([
        'auteurs'=> AuteurController::class,
        'etudiants' => EtudiantController::class,
        'livres' => LivreController::class,
        'emprunts' => EmpruntController::class,
    ]);

});