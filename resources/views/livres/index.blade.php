@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📖 Liste des Livres 
        <span class="badge bg-secondary">{{ $livres->count() }}</span>
    </h2>
    <a href="{{ route('livres.create') }}" class="btn btn-success">
        ➕ Ajouter un livre
    </a>
</div>

{{-- DEBUG : affiche le nombre --}}
<p>Nombre de livres : {{ $livres->count() }}</p>

@if($livres->isEmpty())
    <div class="alert alert-warning">
        Aucun livre trouvé dans la base de données.
    </div>
@else
<div class="table-responsive">
<table class="table table-bordered table-hover shadow bg-white">
    <thead class="table-dark text-center">
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Genre</th>
            <th>Prix</th>
            <th>Année</th>
            <th>Auteur</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($livres as $livre)
        <tr class="text-center align-middle">
            <td>{{ $livre->id }}</td>
            <td><strong>{{ $livre->titre }}</strong></td>
            <td>{{ $livre->genre }}</td>
            <td>{{ $livre->prix }} DH</td>
            <td>{{ $livre->annee }}</td>
            <td>
                @if($livre->auteur)
                    <span class="badge bg-primary">
                        {{ $livre->auteur->prenom }} {{ $livre->auteur->nom }}
                    </span>
                @else
                    <span class="badge bg-danger">Sans auteur</span>
                @endif
            </td>
            <td>
                <a href="{{ route('livres.edit', $livre->id) }}" 
                   class="btn btn-warning btn-sm">✏️ Modifier</a>
                <form action="{{ route('livres.destroy', $livre->id) }}" 
                      method="POST" style="display:inline"
                      onsubmit="return confirm('Supprimer ce livre ?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endif

@endsection