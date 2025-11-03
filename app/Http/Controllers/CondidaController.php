<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Condida;
use App\Models\User;
use App\Models\Diplome;
use App\Models\Langue;
use App\Models\Professionnel;
use App\Models\Personality;
use App\Models\Skill;
use App\Models\Test;
use App\Models\Extra;

class CondidaController extends Controller
{
    public function index()
    {
        // Récupérer tous les condidas depuis la base de données
        $condidas = Condida::all();

        // Passer les condidas récupérés à la vue condida.index
        return view('condida.index', compact('condidas'));
    }

    public function create()
    {
        $users = User::all();
        return view('condida.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'datenaissence' => 'required|date',
            'email' => 'required|email|unique:condidas,email',
            'adresse' => 'required|string|max:255',
            'tel' => 'required|string|max:20',
        ]);

        $condida = Condida::create($validatedData);

        return redirect()->route('condida.index')->with('success', 'Condida ajouté avec succès!');
    }

    public function edit($id)
    {
        $condida = Condida::findOrFail($id);
        $users = User::all();
        return view('condida.edit', compact('condida', 'users'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'datenaissence' => 'required|date',
            'email' => 'required|email|unique:condidas,email,' . $id,
            'adresse' => 'required|string|max:255',
            'tel' => 'required|string|max:20',
        ]);

        $condida = Condida::findOrFail($id);
        $condida->update($validatedData);

        return redirect()->route('condida.index')->with('success', 'Condida mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $condida = Condida::findOrFail($id);
        $condida->delete();

        return redirect()->route('condida.index')->with('success', 'Condida supprimé avec succès!');
    }

    public function showCV($id)
    {
        $condida = Condida::findOrFail($id);
    
        // Récupérer l'utilisateur actuellement connecté
        $user = Auth::user();
    
        // Vérifier si l'utilisateur est administrateur ou le propriétaire du CV
        if ($user->isAdmin() || $user->id === $condida->user_id) {
            $diplomes = Diplome::where('user_id', $condida->user_id)->get();
            $langues = Langue::where('user_id', $condida->user_id)->get();
            $professionnels = Professionnel::where('user_id', $condida->user_id)->get();
            $personalities = Personality::where('user_id', $condida->user_id)->get();
            $skills = Skill::where('user_id', $condida->user_id)->get();
            $tests = Test::where('user_id', $condida->user_id)->get();
            $extras = Extra::where('user_id', $condida->user_id)->get();
    
            return view('condida.cv', compact('condida', 'diplomes', 'langues', 'professionnels', 'personalities', 'skills', 'tests', 'extras'));
        } else {
            return redirect()->route('cv.show')->with('error', 'Accès non autorisé.');
        }
    }
}
