
@extends('layouts.app')

@section('title', 'Modifier un fournisseur')

@section('content')

<div class="card">

    <h1>Modifier un fournisseur</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('fournisseurs.update', $fournisseur) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nom du fournisseur</label>

        <input type="text"
               name="nom"
               value="{{ old('nom', $fournisseur->nom) }}"
               required>

        <label>Description</label>

        <textarea name="description"
                  rows="4">{{ old('description', $fournisseur->description) }}</textarea>

        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>

        <a href="{{ route('fournisseurs.index') }}"
           class="btn btn-back">
            Retour
        </a>

    </form>

</div>

@endsection
