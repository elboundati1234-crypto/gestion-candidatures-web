<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Langue;
use App\Models\User;

class LangueController extends Controller
{
    public function index()
    {
        $langues = Langue::all();
        return view('langue.index', compact('langues'));
    }

    public function create()
    {
        $users = User::all();
        return view('langue.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'lire' => 'required|integer|min:1|max:4',
            'ecrire' => 'required|integer|min:1|max:4',
            'parlez' => 'required|integer|min:1|max:4',
        ]);

        Langue::create([
            'user_id' => $request->user_id,
            'nom' => $request->nom,
            'lire' => $request->lire,
            'ecrire' => $request->ecrire,
            'parlez' => $request->parlez,
        ]);

        return redirect()->route('langue.index')
            ->with('success', 'Langue ajoutée avec succès.');
    }

    public function edit($id)
    {
        $langue = Langue::findOrFail($id);
        $users = User::all();
        return view('langue.edit', compact('langue', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nom' => 'required|string|max:255',
            'lire' => 'required|integer|min:1|max:4',
            'ecrire' => 'required|integer|min:1|max:4',
            'parlez' => 'required|integer|min:1|max:4',
        ]);

        $langue = Langue::findOrFail($id);

        $langue->update([
            'user_id' => $request->user_id,
            'nom' => $request->nom,
            'lire' => $request->lire,
            'ecrire' => $request->ecrire,
            'parlez' => $request->parlez,
        ]);

        return redirect()->route('langue.index')
            ->with('success', 'Langue mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $langue = Langue::findOrFail($id);
        $langue->delete();

        return redirect()->route('langue.index')
            ->with('success', 'Langue supprimée avec succès.');
    }
}
