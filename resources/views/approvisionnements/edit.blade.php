
@extends('layouts.app')

@section('title', 'Modifier un approvisionnement')

@section('content')

<div class="card">

    <h1>Modifier un approvisionnement</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('approvisionnements.update', $approvisionnement) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Référence</label>

        <input type="text"
               name="reference"
               value="{{ old('reference', $approvisionnement->reference) }}"
               required>

        <label>Date de livraison</label>

        <input type="date"
               name="date_livraison"
               value="{{ old('date_livraison', $approvisionnement->date_livraison) }}"
               required>

        <label>Fournisseur</label>

        <select name="fournisseur_id" required>

            @foreach($fournisseurs as $fournisseur)

                <option value="{{ $fournisseur->id }}"
                    {{ old('fournisseur_id', $approvisionnement->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>

                    {{ $fournisseur->nom }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="btn btn-primary">
            Enregistrer les modifications
        </button>

        <a href="{{ route('approvisionnements.index') }}"
           class="btn btn-back">
            Retour
        </a>

    </form>

</div>

@endsection
