@extends('layouts.app')
@section('title', 'Mon profil')
@section('client-profil', 'active')

@section('content')
<h1 class="page-title">Mon profil</h1>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('client.profil.update') }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="{{ auth()->user()->nom }}" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ auth()->user()->prenom }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" value="{{ auth()->user()->telephone }}">
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ auth()->user()->adresse }}">
        </div>
        <div class="form-group">
            <label>Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laisser vide pour ne pas changer">
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" placeholder="Confirmation">
        </div>
        <button type="submit" class="btn-primary">Enregistrer</button>
    </form>
    
    <hr style="margin: 24px 0; border-color: #e2e8f0;">
    
    <form method="POST" action="{{ route('client.compte.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte ?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-danger" style="width: 100%;">Supprimer mon compte</button>
    </form>
</div>
@endsection