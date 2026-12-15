
@extends('layouts.app')

@section('title', 'Liste des fournisseurs')

@section('content')

<div class="page-header">

    <h1>Liste des fournisseurs</h1>

    <a href="{{ route('fournisseurs.create') }}" class="btn">
        + Ajouter un fournisseur
    </a>

</div>

<table>

    <thead>
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($fournisseurs as $fournisseur)

            <tr>

                <td>{{ $fournisseur->nom }}</td>

                <td>{{ $fournisseur->description }}</td>

                <td class="actions">

                    <a href="{{ route('fournisseurs.edit', $fournisseur->id) }}"
                       class="btn-edit">
                        Modifier
                    </a>

                    <form action="{{ route('fournisseurs.destroy', $fournisseur->id) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous supprimer ce fournisseur ?')">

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
                <td colspan="3">Aucun fournisseur trouvé.</td>
            </tr>

        @endforelse

    </tbody>

</table>

@endsection
