<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personality;
use App\Models\User;

class PersonalityController extends Controller
{
    public function index()
    {
        $personalities = Personality::all();
        return view('personalitie.index', compact('personalities'));
    }

    public function create()
    {
        $users = User::all();
        return view('personalitie.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'MBTItype' => 'required|string|max:255',
            'note' => 'nullable|string',
        ]);

        Personality::create($request->all());

        return redirect()->route('personalitie.index')
            ->with('success', 'Personality added successfully.');
    }

    public function edit($id)
    {
        $personality = Personality::findOrFail($id);
        $users = User::all();
        return view('personalitie.edit', compact('personality', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'MBTItype' => 'required|string|max:255',
            'note' => 'nullable|string',
        ]);

        $personality = Personality::findOrFail($id);
        $personality->update($request->all());

        return redirect()->route('personalitie.index')
            ->with('success', 'Personality updated successfully.');
    }

    public function destroy($id)
    {
        $personality = Personality::findOrFail($id);
        $personality->delete();

        return redirect()->route('personalitie.index')
            ->with('success', 'Personality deleted successfully.');
    }
}
