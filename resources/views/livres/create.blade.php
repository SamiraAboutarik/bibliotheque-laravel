@extends('layout')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header bg-success text-white"><h4>➕ Ajouter un Livre</h4></div>
      <div class="card-body">
        <form action="{{ route('livres.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="fw-bold">Titre</label>
            <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}">
            @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Genre</label>
            <select name="genre" class="form-select @error('genre') is-invalid @enderror">
              <option value="">-- Choisir --</option>
              @foreach(['Roman','Science-fiction','Policier','Histoire','Philosophie','Autre'] as $g)
                <option value="{{ $g }}" {{ old('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
              @endforeach
            </select>
            @error('genre')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Prix (DH)</label>
            <input type="number" step="0.01" name="prix" class="form-control @error('prix') is-invalid @enderror" value="{{ old('prix') }}">
            @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Année</label>
            <input type="number" name="annee" class="form-control @error('annee') is-invalid @enderror" value="{{ old('annee') }}">
            @error('annee')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Auteur</label>
            <select name="auteur_id" class="form-select @error('auteur_id') is-invalid @enderror">
              <option value="">-- Choisir un auteur --</option>
              @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}" {{ old('auteur_id') == $auteur->id ? 'selected' : '' }}>
                  {{ $auteur->prenom }} {{ $auteur->nom }}
                </option>
              @endforeach
            </select>
            @error('auteur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">💾 Enregistrer</button>
            <a href="{{ route('livres.index') }}" class="btn btn-secondary">❌ Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection