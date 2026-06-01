@extends('layouts.app')
@section('title', 'Mes devis')
@section('client-devis', 'active')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 class="page-title">Mes devis</h1>
    <a href="{{ route('client.devis.create') }}" class="btn-primary">Nouveau devis</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devis as $d)
                <tr>
                    <td>#{{ $d->id }}</td>
                    <td>{{ $d->description }}</td>
                    <td>{{ number_format($d->montant, 2) }} €</td>
                    <td><span class="badge badge-{{ strtolower(str_replace('é', 'e', $d->statut)) }}">{{ $d->statut }}</span></td>
                    <td>{{ $d->date_creation->format('d/m/Y') }}</td>
                    <td>
                        @if($d->statut == 'En attente')
                            <div class="action-buttons">
                                <button onclick="openEditModal({{ $d->id }}, '{{ addslashes($d->description) }}', {{ $d->montant }})" class="btn-secondary btn-sm">✏️</button>
                                <form method="POST" action="{{ route('client.devis.destroy', $d->id) }}" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm" onclick="return confirm('Supprimer ce devis ?')">🗑️</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Aucun devis</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">Modifier le devis</div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="editDescription" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Montant (€)</label>
                <input type="number" name="montant" id="editMontant" step="0.01" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Annuler</button>
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, description, montant) {
    document.getElementById('editForm').action = '/client/devis/' + id;
    document.getElementById('editDescription').value = description;
    document.getElementById('editMontant').value = montant;
    document.getElementById('editModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}
</script>
@endsection