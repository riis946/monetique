<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        /**$this->middleware('auth');**/
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Récupération de l'adresse du contrat intelligent
        $contractAddress = env('CONTRACT_ADDRESS');

        // On envoie l'adresse à la vue 'home'
        return view('home', [
            'address' => $contractAddress
        ]);
    }
}
