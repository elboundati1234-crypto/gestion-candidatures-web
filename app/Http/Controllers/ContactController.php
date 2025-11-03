<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function contact()
    {
        $users = User::all();
        return view('logout.contact', compact('users'));
    }
    public function destroy($id)
    {
    $contact = Contact::findOrFail($id);
    $contact->delete();

    if (Auth::check()) {
        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Le message a été supprimé avec succès.');
        } else if (Auth::user()->usertype === 'user') {
            return redirect()->route('dashboard')->with('success', 'Le message a été supprimé avec succès.');
        }
    }

    return redirect('/')->with('success', 'Le message a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'contact' => 'nullable|string',
        ]);

        Contact::create([
            'user_id' => $request->user_id,
            'contact' => $request->contact,
        ]);

        return redirect()->route('logout.contact')
            ->with('success', 'message envoyer avec succès.');
    }
    public function Dashboard()
    {
        // Récupérer les messages des utilisateurs de type 'admin'
        $contacts = Contact::whereHas('user', function ($query) {
            $query->where('usertype', 'admin');
        })->get();

        return view('dashboard', compact('contacts'));
    }
   
    
}
