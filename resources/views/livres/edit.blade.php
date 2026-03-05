@extends('layout')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header bg-warning"><h4>✏️ Modifier : {{ $livre->titre }}</h4></div>
      <div class="card-body">
        <form action="{{ route('livres.update', $livre->id) }}" method="POST">
          @csrf @method('PUT')
          <div class="mb-3">
            <label class="fw-bold">Titre</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre', $livre->titre) }}">
          </div>
          <div class="mb-3">
            <label class="fw-bold">Genre</label>
            <select name="genre" class="form-select">
              @foreach(['Roman','Science-fiction','Policier','Histoire','Philosophie','Autre'] as $g)
                <option value="{{ $g }}" {{ $livre->genre == $g ? 'selected' : '' }}>{{ $g }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="fw-bold">Prix (DH)</label>
            <input type="number" step="0.01" name="prix" class="form-control" value="{{ old('prix', $livre->prix) }}">
          </div>
          <div class="mb-3">
            <label class="fw-bold">Année</label>
            <input type="number" name="annee" class="form-control" value="{{ old('annee', $livre->annee) }}">
          </div>
          <div class="mb-3">
            <label class="fw-bold">Auteur</label>
            <select name="auteur_id" class="form-select">
              @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}" {{ $livre->auteur_id == $auteur->id ? 'selected' : '' }}>
                  {{ $auteur->prenom }} {{ $auteur->nom }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">💾 Mettre à jour</button>
            <a href="{{ route('livres.index') }}" class="btn btn-secondary">❌ Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection