<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use App\Models\Contact;
class UserController extends Controller
{
    /**
     * Affiche la liste des utilisateurs.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupérer tous les utilisateurs avec leurs informations
        $users = User::all();

        // Passer les utilisateurs récupérés à la vue user.index
        return view('user.index', compact('users'));
    }

    /**
     * Affiche le formulaire de création d'un utilisateur.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Stocke un nouvel utilisateur dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'usertype' => 'required|in:admin,user',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Création d'un nouvel utilisateur avec hachage du mot de passe
        $user = new User();
        $user->name = $validatedData['name'];
        $user->usertype = $validatedData['usertype'];
        $user->email = $validatedData['email'];
        $user->password = Hash::make($validatedData['password']);
        $user->save();

        // Redirection avec un message de succès
        return redirect()->route('user.index')->with('success', 'Utilisateur ajouté avec succès!');
    }

    /**
     * Affiche le formulaire d'édition d'un utilisateur.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    /**
     * Met à jour les informations d'un utilisateur spécifique.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Validation des données du formulaire pour la mise à jour
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'usertype' => 'required|in:admin,user',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'nullable|string|min:8',
        ]);

        // Récupérer l'utilisateur à mettre à jour
        $user = User::findOrFail($id);
        $user->name = $validatedData['name'];
        $user->usertype = $validatedData['usertype'];
        $user->email = $validatedData['email'];
        
        // Mettre à jour le mot de passe s'il est fourni
        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        $user->save();

        // Redirection avec un message de succès
        return redirect()->route('user.index')->with('success', 'Utilisateur mis à jour avec succès!');
    }

    /**
     * Supprime un utilisateur spécifique de la base de données.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        // Redirection avec un message de succès
        return redirect()->route('user.index')->with('success', 'Utilisateur supprimé avec succès!');
    }
    
  
}
