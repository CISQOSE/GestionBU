<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $tocken = $user->createToken('auth_token')->plainTextToken;

            return redirect()->route('/')->with('token', $tocken);
        }

        return response()->json(['message' => 'Vous n\'êtes pas autorisé à accéder à cette ressource.'], 401);
    }
    
}
