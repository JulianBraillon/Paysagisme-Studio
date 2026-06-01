<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paysagisme Studio - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@auth
<div class="header">
    <div class="logo">
        <h1>🌿 Paysagisme Studio</h1>
        <p>Gestion de devis professionnelle</p>
    </div>
    <div class="user-info">
        <span class="user-name">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
    </div>
</div>

<div class="container">
    <div class="sidebar">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="@yield('admin-dashboard')">
                <span class="sidebar-icon">•</span>
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('admin.clients') }}" class="@yield('admin-clients')">
                <span class="sidebar-icon">•</span>
                <span>Clients</span>
            </a>
            <a href="{{ route('admin.client.create') }}" class="@yield('admin-client-create')">
                <span class="sidebar-icon">•</span>
                <span>Ajouter client</span>
            </a>
            <a href="{{ route('admin.devis') }}" class="@yield('admin-devis')">
                <span class="sidebar-icon">•</span>
                <span>Devis</span>
            </a>
        @else
            <a href="{{ route('client.dashboard') }}" class="@yield('client-dashboard')">
                <span class="sidebar-icon">•</span>
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('client.devis') }}" class="@yield('client-devis')">
                <span class="sidebar-icon">•</span>
                <span>Mes devis</span>
            </a>
            <a href="{{ route('client.devis.create') }}" class="@yield('client-devis-create')">
                <span class="sidebar-icon">•</span>
                <span>Nouveau devis</span>
            </a>
            <a href="{{ route('client.profil') }}" class="@yield('client-profil')">
                <span class="sidebar-icon">•</span>
                <span>Mon profil</span>
            </a>
        @endif
    </div>
    
    <div class="content">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

<footer>
    <p>© 2025 Paysagisme Studio - Tous droits réservés</p>
</footer>
@else
    @yield('content')
@endauth

</body>
</html>