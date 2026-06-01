@extends('layouts.app')
@section('title', 'Accueil')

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

.login-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 48px 40px;
    max-width: 460px;
    width: 100%;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.login-header {
    text-align: center;
    margin-bottom: 36px;
}

.login-icon {
    font-size: 56px;
    margin-bottom: 16px;
}

.login-header h2 {
    color: #166534;
    font-size: 32px;
    font-weight: 700;
    letter-spacing: -0.5px;
    margin-bottom: 8px;
}

.login-header p {
    color: #475569;
    margin-top: 8px;
    font-size: 15px;
}

.login-form .form-group {
    margin-bottom: 24px;
}

.login-form label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
    display: block;
    font-size: 14px;
}

.login-form input {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    font-size: 15px;
    transition: all 0.2s;
    background: white;
}

.login-form input:focus {
    border-color: #166534;
    box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.1);
    outline: none;
}

.login-btn {
    width: 100%;
    padding: 14px;
    background: #166534;
    color: white;
    border: none;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 8px;
}

.login-btn:hover {
    background: #14532d;
    transform: translateY(-2px);
}

.register-link {
    text-align: center;
    margin-top: 28px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
    color: #64748b;
}

.register-link a {
    color: #166534;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}

.register-link a:hover {
    color: #14532d;
    text-decoration: underline;
}

@media (max-width: 768px) {
    .login-card {
        padding: 32px 24px;
        margin: 20px;
    }
    
    .login-header h2 {
        font-size: 28px;
    }
}
</style>

<div class="hero">
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">🌿</div>
                <h2>Paysagisme Studio</h2>
                <p>Gestion de devis professionnelle</p>
            </div>
            
            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif
            
            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="exemple@email.com" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-btn">Se connecter</button>
            </form>
            
            <div class="register-link">
                <p>Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
                <p style="margin-top: 12px; font-size: 12px; color: #94a3b8;">🌿 Créez et gérez vos devis en toute simplicité</p>
            </div>
        </div>
    </div>
</div>
@endsection