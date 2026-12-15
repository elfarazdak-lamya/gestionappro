
@extends('layouts.app')

@section('title', 'Liste des approvisionnements')

@section('content')

<div class="card">

    <h1>Liste des approvisionnements</h1>

    <a href="{{ route('approvisionnements.create') }}"
       class="btn btn-primary">
        + Ajouter un approvisionnement
    </a>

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

                    <td>{{ $approvisionnement->date_livraison }}</td>

                    <td>
                        {{ $approvisionnement->fournisseur->nom }}
                    </td>

                    <td class="actions">

                        <a href="{{ route('approvisionnements.edit', $approvisionnement) }}"
                           class="btn btn-edit">
                            Modifier
                        </a>

                        <form action="{{ route('approvisionnements.destroy', $approvisionnement) }}"
                              method="POST"
                              onsubmit="return confirm('Voulez-vous supprimer cet approvisionnement ?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                Supprimer
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        Aucun approvisionnement disponible.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
