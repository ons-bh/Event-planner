<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Display a listing of user's registrations
     */
    public function index()
    {
        $registrations = Registration::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Store a new registration
     */
    public function store(Request $request, Event $event)
    {
        // Vérifier si l'utilisateur est connecté
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour vous inscrire à un événement.');
        }

        // Vérifier si l'événement a encore des places disponibles
        $currentRegistrations = $event->registrations()->count();
        if ($currentRegistrations >= $event->capacity) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }

        // Vérifier si l'utilisateur est déjà inscrit
        $existingRegistration = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if ($existingRegistration) {
            return back()->with('warning', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Créer l'inscription
        Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Inscription réussie ! Vous êtes maintenant inscrit à cet événement.');
    }

    /**
     * Remove a registration (unregister)
     */
    public function destroy(Event $event)
    {
        $registration = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (! $registration) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à cet événement.');
        }

        $registration->delete();

        return back()->with('success', 'Désinscription réussie.');
    }
}
