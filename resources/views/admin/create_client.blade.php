@extends('layouts.app')
@section('title', 'Ajouter client')
@section('admin-client-create', 'active')

@section('content')
<h1 class="page-title">Ajouter un client</h1>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.client.store') }}">
        @csrf
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone">
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse">
        </div>
        <div class="form-group">
            <label>Rôle</label>
            <select name="role">
                <option value="client">Client</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-primary">Créer le client</button>
    </form>
</div>
@endsection