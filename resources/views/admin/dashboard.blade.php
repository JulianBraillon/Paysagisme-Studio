@extends('layouts.app')
@section('title', 'Administration')
@section('admin-dashboard', 'active')

@section('content')
<h1 class="page-title">Tableau de bord administrateur</h1>

<div class="stats">
    <div class="stat-card">
        <div class="stat-number">{{ $totalClients }}</div>
        <div class="stat-label">Clients</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $totalDevis }}</div>
        <div class="stat-label">Total devis</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $devisEnAttente }}</div>
        <div class="stat-label">En attente</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $devisAcceptes }}</div>
        <div class="stat-label">Acceptés</div>
    </div>
</div>
@endsection