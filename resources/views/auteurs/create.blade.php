@extends('layout')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header bg-success text-white"><h4>➕ Ajouter un Auteur</h4></div>
      <div class="card-body">
        <form action="{{ route('auteurs.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="fw-bold">Nom</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}">
            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Prénom</label>
            <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom') }}">
            @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="fw-bold">Nationalité</label>
            <input type="text" name="nationalite" class="form-control @error('nationalite') is-invalid @enderror" value="{{ old('nationalite') }}">
            @error('nationalite')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">💾 Enregistrer</button>
            <a href="{{ route('auteurs.index') }}" class="btn btn-secondary">❌ Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection