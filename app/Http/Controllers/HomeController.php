<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Exemple de données à afficher dans le tableau
        $rows = [
            ['id' => 1],
            ['id' => 2],
            // Ajoutez autant de lignes que nécessaire
        ];

        return view('admin.dashboard', compact('rows'));
    }
}
