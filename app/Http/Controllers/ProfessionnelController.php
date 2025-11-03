<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professionnel;
use App\Models\User;

class ProfessionnelController extends Controller
{
    public function index()
    {
        $professionnels = Professionnel::all();
        return view('professionnel.index', compact('professionnels'));
    }

    public function create()
    {
        $users = User::all();
        return view('professionnel.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'poste' => 'required|string|max:255',
            'description' => 'required|string',
            'entreprise' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'motif_sortie' => 'nullable|string|max:255',
        ]);

        Professionnel::create($request->all());

        return redirect()->route('professionnel.index')
            ->with('success', 'Expérience professionnelle ajoutée avec succès.');
    }

    public function edit($id)
    {
        $professionnel = Professionnel::findOrFail($id);
        $users = User::all();
        return view('professionnel.edit', compact('professionnel', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'poste' => 'required|string|max:255',
            'description' => 'required|string',
            'entreprise' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'motif_sortie' => 'nullable|string|max:255',
        ]);

        $professionnel = Professionnel::findOrFail($id);
        $professionnel->update($request->all());

        return redirect()->route('professionnel.index')
            ->with('success', 'Expérience professionnelle mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $professionnel = Professionnel::findOrFail($id);
        $professionnel->delete();

        return redirect()->route('professionnel.index')
            ->with('success', 'Expérience professionnelle supprimée avec succès.');
    }
}
