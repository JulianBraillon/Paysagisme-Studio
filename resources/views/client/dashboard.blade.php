@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('client-dashboard', 'active')

@section('content')
<h1 class="page-title">Tableau de bord</h1>

<div class="stats">
    <div class="stat-card">
        <div class="stat-number">{{ auth()->user()->devis->count() }}</div>
        <div class="stat-label">Total devis</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ auth()->user()->devis->where('statut', 'En attente')->count() }}</div>
        <div class="stat-label">En attente</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ auth()->user()->devis->where('statut', 'Accepté')->count() }}</div>
        <div class="stat-label">Acceptés</div>
    </div>
</div>

<div class="card">
    <div class="card-title">
        <span>📋</span> Derniers devis
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devis as $d)
                <tr>
                    <td>{{ $d->description }}</td>
                    <td>{{ number_format($d->montant, 2) }} €</td>
                    <td><span class="badge badge-{{ strtolower(str_replace('é', 'e', $d->statut)) }}">{{ $d->statut }}</span></td>
                    <td>{{ $d->date_creation->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun devis</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection