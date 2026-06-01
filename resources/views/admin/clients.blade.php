@extends('layouts.app')
@section('title', 'Clients')
@section('admin-clients', 'active')

@section('content')
<div style="display: flex; justify-content: space-between; margin-bottom: 24px;">
    <h1 class="page-title">Liste des clients</h1>
    <a href="{{ route('admin.client.create') }}" class="btn-primary">Ajouter client</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $c)
                <tr>
                    <td>#{{ $c->id }}</td>
                    <td>{{ $c->nom }}</td>
                    <td>{{ $c->prenom }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->telephone }}</td>
                    <td>{{ $c->role }}</td>
                    <td>
                        @if($c->role != 'admin')
                            <form method="POST" action="{{ route('admin.client.destroy', $c->id) }}" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Supprimer ce client ?')">🗑️</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center;">Aucun client</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection