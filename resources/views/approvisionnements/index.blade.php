
@extends('layouts.app')

@section('title', 'Liste des approvisionnements')

@section('content')

<div class="page-header">
    <h1>Liste des approvisionnements</h1>

    <a href="{{ route('approvisionnements.create') }}" class="btn">
        + Ajouter un approvisionnement
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>Référence</th>
            <th>Date de livraison</th>
            <th>Fournisseur</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($approvisionnements as $approvisionnement)

            <tr>
                <td>{{ $approvisionnement->reference }}</td>

                <td>{{ $approvisionnement->dateLivraison }}</td>

                <td>{{ $approvisionnement->fournisseur->nom ?? 'Inconnu' }}</td>

                <td class="actions">

                    <a href="{{ route('approvisionnements.edit', $approvisionnement->id) }}"
                       class="btn-edit">
                        Modifier
                    </a>

                    <form action="{{ route('approvisionnements.destroy', $approvisionnement->id) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous supprimer cet approvisionnement ?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Supprimer
                        </button>

                    </form>

                </td>
            </tr>

        @empty

            <tr>
                <td colspan="4">
                    Aucun approvisionnement trouvé.
                </td>
            </tr>

        @endforelse
    </tbody>
</table>

@endsection
