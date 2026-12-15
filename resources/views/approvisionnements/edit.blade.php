
@extends('layouts.app')

@section('title', 'Modifier approvisionnement')

@section('content')

<div class="form-card">

    <h1>Modifier un approvisionnement</h1>

    <form action="{{ route('approvisionnements.update', $approvisionnement->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Référence</label>

        <input
            type="text"
            name="reference"
            value="{{ old('reference', $approvisionnement->reference) }}"
            placeholder="Entrer une référence unique"
            required
        >

        <label>Date de livraison</label>

        <input
            type="date"
            name="date_livraison"
            value="{{ old('date_livraison', $approvisionnement->dateLivraison) }}"
            required
        >

        <label>Fournisseur</label>

        <select name="fournisseur_id" required>

            <option value="">Choisir un fournisseur</option>

            @foreach($fournisseurs as $fournisseur)

                <option
                    value="{{ $fournisseur->id }}"
                    {{ old('fournisseur_id', $approvisionnement->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}
                >
                    {{ $fournisseur->nom }}
                </option>

            @endforeach

        </select>

        <button type="submit" class="btn">
            Enregistrer les modifications
        </button>

        <a href="{{ route('approvisionnements.index') }}" class="btn-back">
            Retour
        </a>

    </form>

</div>

@endsection
