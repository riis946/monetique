@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
    /* ==============================
       MASQUAGE DE LA NAV & SIDEBAR
    ============================== */
    nav, .navbar, .sidebar, aside { 
        display: none !important; 
    }
    
    /* On s'assure que le contenu prend toute la place */
    main, .main-content { 
        margin: 0 !important; 
        padding: 0 !important; 
        width: 100% !important;
    }

    /* ==============================
       RESET & FOND ANIMÉ
    ============================== */
    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #a1c4fd, #c2e9fb, #fbc2eb, #f6d365);
        background-size: 400% 400%;
        animation: gradientShift 8s ease infinite;
        overflow: hidden; /* Empêche le scroll si possible */
    }

    /* ==============================
       KEYFRAMES (Conservés de ton code)
    ============================== */
    @keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
    @keyframes floatUp { 0% { transform: translateY(0) scale(1); opacity: 0.18; } 100% { transform: translateY(-100vh) scale(1.6); opacity: 0; } }
    @keyframes fadeSlideIn { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes bounceIn { 0% { transform: scale(0.5); opacity: 0; } 60% { transform: scale(1.1); opacity: 1; } 100% { transform: scale(1); } }
    @keyframes fadeOut { from { opacity: 1; transform: translateY(0); } to { opacity: 0; transform: translateY(-20px); } }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ==============================
       BULLES FLOTTANTES
    ============================== */
    .bubble {
        position: fixed;
        bottom: -40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.22);
        animation: floatUp linear infinite;
        pointer-events: none;
        z-index: 0;
    }

    /* ==============================
       CENTRAGE TOTAL
    ============================== */
    .main-wrapper {
        min-height: 100vh;
        width: 100vw;
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed; /* Pour être sûr de couvrir toute la vue */
        top: 0;
        left: 0;
        z-index: 1;
    }

    /* ==============================
       CARTE DE LOGIN
    ============================== */
    .login-box {
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 24px;
        padding: 40px;
        color: #1a3c5a;
        animation: fadeSlideIn 0.8s cubic-bezier(.25, .8, .25, 1) both;
        box-shadow: 0 12px 50px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    /* Bouton retour intégré en haut à gauche */
    .back-btn {
        position: absolute;
        top: 20px;
        left: 20px;
        color: #1a3c5a;
        text-decoration: none;
        opacity: 0.6;
        transition: 0.3s;
        font-size: 18px;
    }
    .back-btn:hover { opacity: 1; transform: translateX(-3px); }

    .login-logo { text-align: center; margin-bottom: 6px; animation: bounceIn 0.7s 0.3s both; }
    .login-logo-circle {
        width: 60px; height: 60px; border-radius: 50%;
        background: rgba(255, 255, 255, 0.5); display: inline-flex;
        align-items: center; justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.8);
    }

    .login-box h2 {
        font-size: 1.4rem; font-weight: 300; letter-spacing: 4px;
        margin: 15px 0; text-transform: uppercase; text-align: center;
    }

    .divider { border: none; border-top: 1px solid rgba(255, 255, 255, 0.4); margin-bottom: 30px; }

    /* CHAMPS DE SAISIE */
    .input-group-custom {
        position: relative; display: flex; align-items: center;
        border-bottom: 2px solid rgba(26, 60, 90, 0.2);
        margin-bottom: 30px; padding-bottom: 5px;
    }
    .input-group-custom::after {
        content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px;
        background: #1a3c5a; transition: 0.4s;
    }
    .input-group-custom:focus-within::after { width: 100%; }
    .input-group-custom input {
        background: transparent; border: none; outline: none;
        width: 100%; padding: 10px 0; color: #1a3c5a; font-size: 14px;
    }

    /* BOUTON LOGIN */
    .btn-login {
        width: 100%; padding: 15px;
        background: #1a3c5a; color: #fff; border: none;
        border-radius: 12px; font-weight: 700; letter-spacing: 2px;
        cursor: pointer; transition: 0.3s;
    }
    .btn-login:hover { background: #001f3f; transform: translateY(-2px); }

    /* SPINNER & SUCCÈS */
    .btn-spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.8s linear infinite; margin: auto; }
    .login-success { display: none; flex-direction: column; align-items: center; padding: 20px 0; }
</style>

{{-- Bulles --}}
<div class="bubble" style="width:20px;height:20px;left:10%;animation-duration:8s;"></div>
<div class="bubble" style="width:15px;height:15px;left:30%;animation-duration:10s;animation-delay:2s;"></div>
<div class="bubble" style="width:25px;height:25px;left:70%;animation-duration:12s;animation-delay:1s;"></div>
<div class="bubble" style="width:10px;height:10px;left:90%;animation-duration:9s;animation-delay:4s;"></div>

<div class="main-wrapper">
    <div class="login-box">
        <!-- Bouton Retour -->
        <a href="/" class="back-btn"><i class="fa fa-arrow-left"></i></a>

        <div class="login-logo">
            <div class="login-logo-circle">
                <i class="fa fa-user"></i>
            </div>
        </div>

        <h2>User Login</h2>
        <hr class="divider">

        <div id="loginForm">
            <form method="POST" action="{{ route('login') }}" id="loginFormEl">
                @csrf
                <div class="input-group-custom">
                    <i class="fa fa-envelope" style="margin-right:15px; opacity:0.6;"></i>
                    <input id="email" type="email" name="email" placeholder="Email ID" required autofocus>
                </div>

                <div class="input-group-custom">
                    <i class="fa fa-lock" style="margin-right:15px; opacity:0.6;"></i>
                    <input id="password" type="password" name="password" placeholder="Password" required>
                </div>

                <div style="display:flex; justify-content:space-between; font-size:0.8rem; margin-bottom:25px;">
                    <label style="cursor:pointer;"><input type="checkbox" name="remember"> Remember me</label>
                    <a href="{{ route('password.request') }}" style="color:#1a3c5a; text-decoration:none; font-style:italic;">Forgot?</a>
                </div>

                <button type="button" class="btn-login" id="loginBtn" onclick="handleLogin()">
                    <span id="btnLabel">LOGIN</span>
                    <div class="btn-spinner" id="btnSpinner"></div>
                </button>
            </form>
        </div>

        <div class="login-success" id="loginSuccess">
            <div style="width:50px; height:50px; border-radius:50%; background:rgba(29,158,117,0.2); display:flex; align-items:center; justify-content:center; margin-bottom:10px;">
                <i class="fa fa-check" style="color:#0f6e56; font-size:24px;"></i>
            </div>
            <div style="color:#0f6e56; font-weight:600;">Connexion réussie !</div>
        </div>
    </div>
</div>

<script>
    function handleLogin() {
        const btn = document.getElementById('loginBtn');
        const label = document.getElementById('btnLabel');
        const spinner = document.getElementById('btnSpinner');
        const form = document.getElementById('loginForm');
        const success = document.getElementById('loginSuccess');

        label.style.display = 'none';
        spinner.style.display = 'block';
        btn.disabled = true;

        setTimeout(() => {
            spinner.style.display = 'none';
            form.style.animation = 'fadeOut 0.4s both';
            setTimeout(() => {
                form.style.display = 'none';
                success.style.display = 'flex';
                setTimeout(() => { document.getElementById('loginFormEl').submit(); }, 800);
            }, 400);
        }, 1200);
    }
</script>

@endsection