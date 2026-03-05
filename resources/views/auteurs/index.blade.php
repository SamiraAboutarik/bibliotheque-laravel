@extends('layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👤 Liste des Auteurs <span class="badge bg-secondary">{{ $auteurs->count() }}</span></h2>
    <a href="{{ route('auteurs.create') }}" class="btn btn-success">➕ Ajouter un auteur</a>
</div>
<table class="table table-bordered table-hover shadow bg-white">
    <thead class="table-dark text-center">
        <tr><th>#</th><th>Nom</th><th>Prénom</th><th>Nationalité</th><th>Livres</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($auteurs as $auteur)
        <tr class="text-center align-middle">
            <td>{{ $auteur->id }}</td>
            <td><strong>{{ $auteur->nom }}</strong></td>
            <td>{{ $auteur->prenom }}</td>
            <td>{{ $auteur->nationalite }}</td>
            <td><span class="badge bg-info">{{ $auteur->livres_count }} livre(s)</span></td>
            <td>
                <a href="{{ route('auteurs.edit', $auteur->id) }}" class="btn btn-warning btn-sm">✏️</a>
                <form action="{{ route('auteurs.destroy', $auteur->id) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Supprimer cet auteur et tous ses livres ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection