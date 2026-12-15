
@extends('layouts.app')

@section('title', 'Modifier fournisseur')

@section('content')

<div class="form-card">
    <h1>Modifier un fournisseur</h1>

    <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom du fournisseur</label>
        <input type="text" name="nom"
               value="{{ old('nom', $fournisseur->nom) }}" required>

        <label>Description</label>
        <textarea name="description">{{ old('description', $fournisseur->description) }}</textarea>

        <button type="submit" class="btn">Enregistrer les modifications</button>

        <a href="{{ route('fournisseurs.index') }}" class="btn-back">
            Retour
        </a>
    </form>
</div>

@endsection
