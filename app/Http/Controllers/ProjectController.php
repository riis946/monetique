<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        // On récupère l'adresse pour l'afficher sur ton site
        $contractAddress = env('CONTRACT_ADDRESS');
        
        return view('welcome', [
            'address' => $contractAddress
        ]);
    }
}