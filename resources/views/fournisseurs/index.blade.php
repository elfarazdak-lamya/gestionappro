
@extends('layouts.app')

@section('title', 'Liste des fournisseurs')

@section('content')

<div class="card">

    <h1>Liste des fournisseurs</h1>

    <a href="{{ route('fournisseurs.create') }}"
       class="btn btn-primary">
        + Ajouter un fournisseur
    </a>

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

                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}"
                           class="btn btn-edit">
                            Modifier
                        </a>

                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}"
                              method="POST"
                              onsubmit="return confirm('Voulez-vous supprimer ce fournisseur ?')">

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
                    <td colspan="3">Aucun fournisseur disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
