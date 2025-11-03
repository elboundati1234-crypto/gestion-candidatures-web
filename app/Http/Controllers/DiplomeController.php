<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diplome;
use App\Models\User;

class DiplomeController extends Controller
{
    public function index()
    {
        $diplomes = Diplome::all();
        return view('diplome.index', compact('diplomes'));
    }

    public function create()
    {
        $users = User::all();
        return view('diplome.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'titre' => 'required|string|max:255',
            'etablissement' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'mention' => 'required|string|max:255',
            'note' => 'required|numeric|min:0|max:20',
        ]);

        Diplome::create($validatedData);

        return redirect()->route('diplome.index')->with('success', 'Diplome ajouté avec succès!');
    }

    public function edit($id)
    {
        $diplome = Diplome::findOrFail($id);
        $users = User::all();
        return view('diplome.edit', compact('diplome', 'users'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'titre' => 'required|string|max:255',
            'etablissement' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'mention' => 'required|string|max:255',
            'note' => 'required|numeric|min:0|max:20',
        ]);

        $diplome = Diplome::findOrFail($id);
        $diplome->update($validatedData);

        return redirect()->route('diplome.index')->with('success', 'Diplome mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $diplome = Diplome::findOrFail($id);
        $diplome->delete();

        return redirect()->route('diplome.index')->with('success', 'Diplome supprimé avec succès!');
    }
}
