<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extra;
use App\Models\User;

class ExtraController extends Controller
{
    public function index()
    {
        $extras = Extra::with('user')->get();
        return view('extra.index', compact('extras'));
    }

    public function create()
    {
        $users = User::all();
        return view('extra.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        Extra::create([
            'user_id' => $request->user_id,
            'notes' => $request->notes,
        ]);

        return redirect()->route('extra.index')
            ->with('success', 'Extra information added successfully.');
    }

    public function edit($id)
    {
        $extra = Extra::findOrFail($id);
        $users = User::all();
        return view('extra.edit', compact('extra', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $extra = Extra::findOrFail($id);
        $extra->update([
            'user_id' => $request->user_id,
            'notes' => $request->notes,
        ]);

        return redirect()->route('extra.index')
            ->with('success', 'Extra information updated successfully.');
    }

    public function destroy($id)
    {
        $extra = Extra::findOrFail($id);
        $extra->delete();

        return redirect()->route('extra.index')
            ->with('success', 'Extra information deleted successfully.');
    }
}

