<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Méthode pour afficher le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Méthode pour traiter la soumission du formulaire de connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Rediriger selon le rôle
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.events.index');
            }

            return redirect()->route('events.index');
        }

        return back()->withErrors([
            'email' => 'Les informations d\'identification ne correspondent pas.',
        ])->onlyInput('email');
    }

    // Méthode pour afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Méthode pour traiter la soumission du formulaire d'inscription
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'user',

        ]);
        // Connecter automatiquement l'utilisateur après inscription
        Auth::login($user);

        return redirect()->route('events.index')->with('success', 'Inscription réussie !');
    }

    // Méthode pour déconnecter l'utilisateur
    public function logout()
    {
        Auth::logout();

        return redirect()->route('login')->with('success', 'Déconnexion réussie');
    }
}
