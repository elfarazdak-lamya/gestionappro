
@extends('layouts.app')

@section('title', 'Ajouter fournisseur')

@section('content')

<div class="form-card">
    <h1>Ajouter un fournisseur</h1>

    <form action="{{ route('fournisseurs.store') }}" method="POST">
        @csrf

        <label>Nom du fournisseur</label>
        <input type="text" name="nom" value="{{ old('nom') }}"
               placeholder="Nom du fournisseur" required>

        <label>Description</label>
        <textarea name="description" placeholder="Description">{{ old('description') }}</textarea>

        <button type="submit" class="btn">Enregistrer</button>

        <a href="{{ route('fournisseurs.index') }}" class="btn-back">
            Retour
        </a>
    </form>
</div>

@endsection
