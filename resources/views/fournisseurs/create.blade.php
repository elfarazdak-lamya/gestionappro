
@extends('layouts.app')

@section('title', 'Ajouter un fournisseur')

@section('content')

<div class="card">

    <h1>Ajouter un fournisseur</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('fournisseurs.store') }}" method="POST">

        @csrf

        <label>Nom du fournisseur</label>

        <input type="text"
               name="nom"
               value="{{ old('nom') }}"
               placeholder="Entrer le nom"
               required>

        <label>Description</label>

        <textarea name="description"
                  rows="4"
                  placeholder="Entrer une description">{{ old('description') }}</textarea>

        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="{{ route('fournisseurs.index') }}"
           class="btn btn-back">
            Retour
        </a>

    </form>

</div>

@endsection
