<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    // Afficher tous les fournisseurs
    public function index()
    {
        $fournisseurs = Fournisseur::all();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    // Afficher formulaire d'ajout
    public function create()
    {
        return view('fournisseurs.create');
    }

    // Enregistrer un fournisseur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Fournisseur::create([
            'nom' => $request->nom,
            'description' => $request->description
        ]);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }

    // Afficher formulaire de modification
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    // Modifier un fournisseur
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $fournisseur->update([
            'nom' => $request->nom,
            'description' => $request->description
        ]);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur modifié avec succès.');
    }

    // Supprimer un fournisseur
    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }
}
