<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Après le login, l'utilisateur est envoyé vers la gestion des campagnes.
     *
     * @var string
     */
    protected $redirectTo = '/manage-campaigns'; // MODIFIÉ ICI

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}