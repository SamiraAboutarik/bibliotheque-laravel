@extends('layout')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header bg-warning"><h4>✏️ Modifier : {{ $auteur->prenom }} {{ $auteur->nom }}</h4></div>
      <div class="card-body">
        <form action="{{ route('auteurs.update', $auteur->id) }}" method="POST">
          @csrf @method('PUT')
          <div class="mb-3">
            <label class="fw-bold">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $auteur->nom) }}">
          </div>
          <div class="mb-3">
            <label class="fw-bold">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $auteur->prenom) }}">
          </div>
          <div class="mb-3">
            <label class="fw-bold">Nationalité</label>
            <input type="text" name="nationalite" class="form-control" value="{{ old('nationalite', $auteur->nationalite) }}">
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">💾 Mettre à jour</button>
            <a href="{{ route('auteurs.index') }}" class="btn btn-secondary">❌ Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection