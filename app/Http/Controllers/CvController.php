<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Condida;

class CvController extends Controller
{
    public function showCv()
    {
        // Récupérer l'utilisateur actuellement connecté
        $user = Auth::user();

        // Récupérer le condida associé à cet utilisateur
        $condida = $user->condida;

        // Si l'utilisateur n'a pas de condida associé, on peut rediriger ou afficher un message d'erreur
        if (!$condida) {
            return redirect()->route('home')->with('error', 'CV non trouvé.');
        }

        // Récupérer les relations associées
        $diplomes = $condida->diplomes;
        $langues = $condida->langues;
        $professionnels = $condida->professionnels;
        $personalities = $condida->personalities;
        $skills = $condida->skills;
        $tests = $condida->tests;
        $extras = $condida->extras;

        // Passer les données à la vue
        return view('cv', compact('condida', 'diplomes', 'langues', 'professionnels', 'personalities', 'skills', 'tests', 'extras'));
    }
}
