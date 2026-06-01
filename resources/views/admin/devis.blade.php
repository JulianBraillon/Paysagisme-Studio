@extends('layouts.app')
@section('title', 'Devis')
@section('admin-devis', 'active')

@section('content')
<h1 class="page-title">Gestion des devis</h1>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Client</th><th>Description</th><th>Montant</th><th>Statut</th><th>Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devis as $d)
                <tr>
                    <td>#{{ $d->id }}</td>
                    <td>{{ $d->client->prenom }} {{ $d->client->nom }}</td>
                    <td>{{ $d->description }}</td>
                    <td>{{ number_format($d->montant, 2) }} €</td>
                    <td>
                        <form method="POST" action="{{ route('admin.devis.statut', $d->id) }}" style="display: inline;">
                            @csrf @method('PATCH')
                            <select name="statut" onchange="this.form.submit()" class="badge" style="padding: 6px;">
                                <option value="En attente" {{ $d->statut == 'En attente' ? 'selected' : '' }}>En attente</option>
                                <option value="Accepté" {{ $d->statut == 'Accepté' ? 'selected' : '' }}>Accepté</option>
                                <option value="Refusé" {{ $d->statut == 'Refusé' ? 'selected' : '' }}>Refusé</option>
                            </select>
                        </form>
                    </td>
                    <td>{{ $d->date_creation->format('d/m/Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.devis.destroy', $d->id) }}" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Supprimer ce devis ?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center;">Aucun devis</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection