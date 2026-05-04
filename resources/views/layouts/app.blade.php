<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CrowdChain INPTIC</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 85px;
            --accent-color: #4f46e5;
            --text-main: #1e293b;
            --text-gray: #64748b;
            --hover-bg: rgba(255, 255, 255, 0.45);
            --transition-speed: 0.35s;
        }

        body {
            margin: 0;
            display: flex;
            min-height: 100vh;
            font-family: 'Nunito', sans-serif;
            overflow-x: hidden;
            color: var(--text-main);
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb, #fbc2eb, #f6d365);
            background-size: 400% 400%;
            animation: bgGradientShift 12s ease infinite;
        }

        @keyframes bgGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(18px);
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: width var(--transition-speed) ease;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.35);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            height: 90px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed, #ec4899, #f59e0b);
            background-size: 300% 300%;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
        }

        .brand-name {
            font-weight: 700;
        }

        .sidebar.collapsed .brand-name {
            display: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 14px 10px;
            margin: 0;
            flex: 1;
        }

        .nav-item-custom {
            margin-bottom: 4px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            color: var(--text-gray);
            text-decoration: none;
            height: 50px;
            padding: 0 16px;
            border-radius: 12px;
            transition: 0.2s;
        }

        .nav-link-custom:hover {
            background: var(--hover-bg);
            color: var(--accent-color);
            transform: translateX(4px);
        }

        .nav-link-custom.active {
            background: rgba(255,255,255,0.55);
            color: var(--accent-color);
            font-weight: 700;
        }

        .nav-link-custom i {
            min-width: 28px;
            margin-right: 12px;
        }

        .sidebar.collapsed .nav-text {
            display: none;
        }

        /* FOOTER */
        .sidebar-footer {
            padding: 16px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.25);
        }

        .toggle-btn {
            width: 100%;
            height: 40px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            cursor: pointer;
        }

        /* CONTENT */
        .content-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            transition: margin-left var(--transition-speed) ease;
        }

        .sidebar.collapsed + .content-wrapper {
            margin-left: var(--sidebar-collapsed-width);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .content-wrapper {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR COMPLET -->
<nav class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="brand-box">
            <div class="brand-logo">C</div>
            <span class="brand-name">CrowdChain</span>
        </div>
    </div>

    <ul class="sidebar-menu">

        @auth

        {{-- LIEN DASHBOARD MIS À JOUR --}}
        <li class="nav-item-custom">
            <a class="nav-link-custom {{ Request::is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-house-user"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </li>

        <li class="nav-item-custom">
            <a class="nav-link-custom {{ Request::is('campaigns*') ? 'active' : '' }}" href="{{ route('campaigns.index') }}">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <span class="nav-text">Mes Campagnes</span>
            </a>
        </li>

        <li class="nav-item-custom">
            <a class="nav-link-custom {{ Request::is('transactions*') ? 'active' : '' }}" href="{{ route('transactions.history') }}">
                <i class="fa-solid fa-link"></i>
                <span class="nav-text">Blockchain</span>
            </a>
        </li>

        <li class="nav-item-custom">
            <a class="nav-link-custom {{ Request::is('statistics*') ? 'active' : '' }}" href="{{ route('statistics.index') }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span class="nav-text">Analyses</span>
            </a>
        </li>

        @endauth

        @guest
        <li class="nav-item-custom">
            <a class="nav-link-custom" href="{{ route('login') }}">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span class="nav-text">Connexion</span>
            </a>
        </li>
        @endguest

    </ul>

    <div class="sidebar-footer">

        @auth
        <a class="nav-link-custom text-danger mb-2"
           href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

            <i class="fa-solid fa-power-off"></i>
            <span class="nav-text">Déconnexion</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        @endauth

        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="fa-solid fa-chevron-left" id="toggleIcon"></i>
        </button>

    </div>
</nav>

<!-- CONTENT -->
<div class="content-wrapper">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const sidebar = document.getElementById('sidebar');
const toggleIcon = document.getElementById('toggleIcon');

function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
    toggleIcon.classList.toggle('fa-chevron-left');
    toggleIcon.classList.toggle('fa-chevron-right');
}
</script>

</body>
</html>