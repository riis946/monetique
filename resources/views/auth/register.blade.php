@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
    /* ==============================
       RESET & FOND ANIMÉ
    ============================== */
    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #a1c4fd, #c2e9fb, #fbc2eb, #f6d365);
        background-size: 400% 400%;
        animation: gradientShift 8s ease infinite;
    }

    @keyframes gradientShift {
        0%   { background-position: 0% 50%; }
        50%  { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes floatUp {
        0%   { transform: translateY(0) scale(1); opacity: 0.18; }
        100% { transform: translateY(-100vh) scale(1.6); opacity: 0; }
    }

    @keyframes fadeSlideIn {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes bounceIn {
        0%   { transform: scale(0.5); opacity: 0; }
        60%  { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(1); }
    }

    /* ==============================
       ANIMATION DE LA NAV (CrowdChain & Connexion)
    ============================== */

    /* On cible le titre CrowdChain */
    .navbar-brand {
        color: #ffffff !important;
        font-weight: bold;
        letter-spacing: 2px;
        animation: fadeSlideIn 1s 0.2s both;
        /* Arrive un peu avant le formulaire */
        transition: transform 0.3s ease, text-shadow 0.3s ease;
    }

    .navbar-brand:hover {
        transform: scale(1.05);
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
    }

    /* On cible le lien Connexion (souvent dans nav-link) */
    .nav-link,
    .navbar-nav a {
        color: rgba(255, 255, 255, 0.8) !important;
        animation: fadeSlideIn 1s 0.3s both;
        position: relative;
        transition: color 0.3s;
    }

    .nav-link:hover {
        color: #ffffff !important;
    }

    /* Petit trait animé sous "Connexion" au survol */
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: #ffffff;
        transition: width 0.3s ease;
    }

    .nav-link:hover::after {
        width: 100%;
    }

    /* S'assurer que la barre de navigation est bien au-dessus des bulles */
    nav,
    .navbar {
        position: relative;
        z-index: 10;
        background: rgba(0, 0, 0, 0.2) !important;
        /* Optionnel : assombrit légèrement la nav pour plus de lisibilité */
        backdrop-filter: blur(5px);
    }

    /* ==============================
       ALERTE ERREUR
    ============================== */
    .btn-login.btn-error {
        background: linear-gradient(135deg, #993c1d, #d85a30) !important;
        animation: none !important;
    }

    /* ==============================
       BULLES FLOTTANTES
    ============================== */
    .bubble {
        position: fixed;
        bottom: -40px;
        border-radius: 50%;
        background: rgba(255,255,255,0.22);
        animation: floatUp linear infinite;
        pointer-events: none;
        z-index: 0;
    }

    /* ==============================
       CENTRAGE & CARTE
    ============================== */
    .main-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        position: relative;
        z-index: 1;
    }

    .register-box {
        width: 100%;
        max-width: 480px;
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255,255,255,0.45);
        border-radius: 20px;
        padding: 36px;
        color: #1a3c5a;
        animation: fadeSlideIn 0.8s cubic-bezier(.25,.8,.25,1) both;
        box-shadow: 0 8px 40px rgba(100,120,200,0.18);
    }

    .register-logo {
        text-align: center;
        margin-bottom: 6px;
        animation: bounceIn 0.7s 0.3s both;
    }

    .register-logo-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: rgba(255,255,255,0.55);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255,255,255,0.8);
    }

    .register-logo-circle i { font-size: 22px; color: #1a3c5a; }

    .register-box h2 {
        font-size: 1.5rem;
        font-weight: 300;
        letter-spacing: 4px;
        margin: 16px 0;
        text-transform: uppercase;
        text-align: center;
    }

    .divider { border: none; border-top: 1px solid rgba(255,255,255,0.6); margin: 0 0 24px; }

    /* ==============================
       CHAMPS DE SAISIE
    ============================== */
    .input-group-custom {
        position: relative;
        display: flex;
        align-items: center;
        border-bottom: 2px solid rgba(26,60,90,0.35);
        margin-bottom: 25px;
        padding-bottom: 4px;
        transition: all 0.3s;
    }

    .input-group-custom::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #001f3f;
        transition: width 0.4s;
    }

    .input-group-custom:focus-within::after { width: 100%; }

    .input-group-custom i {
        font-size: 0.9rem;
        padding-right: 12px;
        color: #1a3c5a;
        opacity: 0.7;
    }

    .input-group-custom input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #1a3c5a !important;
        width: 100%;
        padding: 8px 0;
        outline: none;
        font-size: 14px;
    }

    .input-group-custom input::placeholder { color: rgba(26,60,90,0.45); }

    /* Erreurs de validation */
    .is-invalid-custom { border-bottom-color: #d85a30 !important; }
    .error-text { font-size: 11px; color: #993c1d; position: absolute; bottom: -18px; left: 25px; }

    /* ==============================
       BOUTON REGISTER
    ============================== */
    .btn-register {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #001f3f 0%, #1a3c5a 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.3s;
        margin-top: 10px;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(0,31,63,0.35);
    }
</style>

{{-- Bulles --}}
<div class="bubble" style="width:20px;height:20px;left:10%;animation-duration:8s;"></div>
<div class="bubble" style="width:30px;height:30px;left:35%;animation-duration:12s;animation-delay:2s;"></div>
<div class="bubble" style="width:15px;height:15px;left:70%;animation-duration:9s;animation-delay:1s;"></div>
<div class="bubble" style="width:25px;height:25px;left:85%;animation-duration:11s;animation-delay:4s;"></div>

<div class="main-wrapper">
    <div class="register-box">
        <div class="register-logo">
            <div class="register-logo-circle">
                <i class="fa fa-user-plus"></i>
            </div>
        </div>

        <h2>Create Account</h2>
        <hr class="divider">

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="input-group-custom @error('name') is-invalid-custom @enderror">
                <i class="fa fa-user"></i>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" required autofocus>
                @error('name') <span class="error-text"><strong>{{ $message }}</strong></span> @enderror
            </div>

            <!-- Email -->
            <div class="input-group-custom @error('email') is-invalid-custom @enderror">
                <i class="fa fa-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
                @error('email') <span class="error-text"><strong>{{ $message }}</strong></span> @enderror
            </div>

            <!-- Password -->
            <div class="input-group-custom @error('password') is-invalid-custom @enderror">
                <i class="fa fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="Password" required>
                @error('password') <span class="error-text"><strong>{{ $message }}</strong></span> @enderror
            </div>

            <!-- Confirm Password -->
            <div class="input-group-custom">
                <i class="fa fa-check-circle"></i>
                <input id="password-confirm" type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>

            <button type="submit" class="btn-register">
                Register Now
            </button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.8rem; font-style: italic;">
            Already have an account? <a href="{{ route('login') }}" style="color: #1a3c5a; text-decoration: underline;">Login here</a>
        </div>
    </div>
</div>

@endsection