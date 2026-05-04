<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Tu pourras ici récupérer tes stats (ex: nombre de campagnes, total ETH, etc.)
        return view('dashboard'); 
    }
}
