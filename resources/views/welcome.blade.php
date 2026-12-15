
@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<div class="card" style="text-align:center; padding:60px 25px;">

    <h1>Bienvenue dans notre application</h1>

    <p style="margin-bottom:30px;">
        Gestion des fournisseurs et des approvisionnements.
    </p>

    <a href="{{ route('fournisseurs.index') }}"
       class="btn btn-primary">
        Gestion des fournisseurs
    </a>

    <a href="{{ route('approvisionnements.index') }}"
       class="btn btn-edit">
        Gestion des approvisionnements
    </a>

</div>

@endsection
