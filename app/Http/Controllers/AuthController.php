<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    // Login method
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) { 
            $user = Auth::user();
            $tocken = $user->createToken('auth_token')->plainTextToken;

            return redirect()->route('home')->with('success', 'Connexion réussie.')->with('token', $tocken);
        }else{
            if (User::where('email', $request->email)->exists()) {
                return response()->json(['message' => 'Mot de passe incorrect.'], 401);
            } else {
                return response()->json(['message' => 'Utilisateur non trouvé.'], 404);
            }
        }
    }

    // Registration method
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Inscription réussie. Veuillez vous connecter.');
    }

    // Logout method
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Déconnexion réussie.');
    }
}
