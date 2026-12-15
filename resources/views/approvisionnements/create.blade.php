
@extends('layouts.app')

@section('title', 'Ajouter un approvisionnement')

@section('content')

<div class="card">

    <h1>Ajouter un approvisionnement</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('approvisionnements.store') }}"
          method="POST">

        @csrf

        <label>Référence</label>

        <input type="text"
               name="reference"
               value="{{ old('reference') }}"
               placeholder="Exemple : REF001"
               required>

        <label>Date de livraison</label>

        <input type="date"
               name="date_livraison"
               value="{{ old('date_livraison') }}"
               required>

        <label>Fournisseur</label>

        <select name="fournisseur_id" required>

            <option value="">Choisir un fournisseur</option>

            @foreach($fournisseurs as $fournisseur)

                <option value="{{ $fournisseur->id }}"
                    {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>

                    {{ $fournisseur->nom }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="{{ route('approvisionnements.index') }}"
           class="btn btn-back">
            Retour
        </a>

    </form>

</div>

@endsection
