@extends('layouts.app')
@section('title', 'Nouveau devis')
@section('client-devis-create', 'active')

@section('content')
<h1 class="page-title">Nouvelle demande de devis</h1>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('client.devis.store') }}">
        @csrf
        <div class="form-group">
            <label>Description du projet</label>
            <textarea name="description" rows="5" required placeholder="Décrivez votre projet en détail..."></textarea>
        </div>
        <div class="form-group">
            <label>Montant estimé (€)</label>
            <input type="number" name="montant" step="0.01" required placeholder="0.00">
        </div>
        <button type="submit" class="btn-primary">Envoyer la demande</button>
    </form>
</div>
@endsection