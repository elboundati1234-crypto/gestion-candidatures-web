<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Condida;
use App\Models\Contact;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCvs = Condida::count();
        $contacts = Contact::with('user')->get();
        $contacts = Contact::whereHas('user', function($query) {
            $query->where('usertype', '!=', 'admin');
        })->get();


        return view('admin.dashboard', compact('totalUsers', 'totalCvs', 'contacts'));
    }
}
