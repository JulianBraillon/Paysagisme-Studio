@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
<style>
.hero {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
    background-image: url('{{ asset("img/jardin.jpg") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.5) 100%);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 20px;
}

.register-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 40px;
    max-width: 520px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.register-card::-webkit-scrollbar {
    width: 6px;
}

.register-card::-webkit-scrollbar-track {
    background: #e2e8f0;
    border-radius: 10px;
}

.register-card::-webkit-scrollbar-thumb {
    background: #166534;
    border-radius: 10px;
}

.register-header {
    text-align: center;
    margin-bottom: 28px;
}

.register-icon {
    font-size: 48px;
    margin-bottom: 12px;
}

.register-header h2 {
    color: #166534;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.5px;
    margin-bottom: 6px;
}

.register-header p {
    color: #475569;
    font-size: 14px;
}

.register-form .form-group {
    margin-bottom: 18px;
}

.register-form label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
    display: block;
    font-size: 13px;
}

.register-form input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.2s;
    background: white;
}

.register-form input:focus {
    border-color: #166534;
    box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.1);
    outline: none;
}

.register-btn {
    width: 100%;
    padding: 12px;
    background: #166534;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 12px;
}

.register-btn:hover {
    background: #14532d;
    transform: translateY(-2px);
}

.login-link {
    text-align: center;
    margin-top: 24px;
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 14px;
}

.login-link a {
    color: #166534;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}

.login-link a:hover {
    color: #14532d;
    text-decoration: underline;
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .register-card {
        padding: 28px 20px;
        margin: 20px;
        max-height: 85vh;
    }
    
    .grid-2 {
        grid-template-columns: 1fr;
    }
    
    .register-header h2 {
        font-size: 24px;
    }
}
</style>

<div class="hero">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
        <div class="register-card">
            <div class="register-header">
                <div class="register-icon">🌿</div>
                <h2>Créer un compte</h2>
                <p>Rejoignez Paysagisme Studio</p>
            </div>
            
            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            
            <form class="register-form" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Dupont" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Jean" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="jean.dupont@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="06 12 34 56 78 (optionnel)">
                </div>
                
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Ville, code postal (optionnel)">
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmation</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required>
                    </div>
                </div>
                
                <button type="submit" class="register-btn">S'inscrire</button>
            </form>
            
            <div class="login-link">
                <p>Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
                <p style="margin-top: 10px; font-size: 11px; color: #94a3b8;">Créez et gérez vos devis en toute simplicité</p>
            </div>
        </div>
    </div>
</div>
@endsection