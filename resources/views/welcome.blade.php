
@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<div class="hero">
    <h1>Bienvenue dans notre application</h1>

    <p>
        Système de gestion des fournisseurs et des approvisionnements.
    </p>

    <div class="home-buttons">
        <a href="{{ route('fournisseurs.index') }}" class="btn">
            Gestion des fournisseurs
        </a>

        <a href="{{ route('approvisionnements.index') }}" class="btn btn-green">
            Gestion des approvisionnements
        </a>
    </div>
</div>

@endsection
