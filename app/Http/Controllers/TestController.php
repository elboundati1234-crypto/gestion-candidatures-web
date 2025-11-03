<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\User; // Assuming User model is already defined

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::all();
        return view('test.index', compact('tests'));
    }

    public function create()
    {
        // Assuming you want to pass users to select from in the create form
        $users = User::all();
        return view('test.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'test' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'moyen' => 'nullable|string|max:255',
            'note' => 'nullable|integer',
        ]);

        Test::create([
            'user_id' => $request->user_id,
            'test' => $request->test,
            'type' => $request->type,
            'moyen' => $request->moyen,
            'note' => $request->note,
        ]);

        return redirect()->route('test.index')
            ->with('success', 'Test ajouté avec succès.');
    }

    public function edit($id)
    {
        $test = Test::findOrFail($id);
        $users = User::all();
        return view('test.edit', compact('test', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'test' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'moyen' => 'nullable|string|max:255',
            'note' => 'nullable|integer',
        ]);

        $test = Test::findOrFail($id);

        $test->update([
            'user_id' => $request->user_id,
            'test' => $request->test,
            'type' => $request->type,
            'moyen' => $request->moyen,
            'note' => $request->note,
        ]);

        return redirect()->route('test.index')
            ->with('success', 'Test mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();

        return redirect()->route('test.index')
            ->with('success', 'Test supprimé avec succès.');
    }
}
