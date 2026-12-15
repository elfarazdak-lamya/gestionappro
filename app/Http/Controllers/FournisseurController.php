<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FournisseurController extends Controller
{
    // Afficher tous les fournisseurs
    public function index()
    {
        $fournisseurs = Fournisseur::all();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('fournisseurs.create');
    }

    // Enregistrer un fournisseur
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100|unique:fournisseurs,nom',
            'description' => 'nullable|string'
        ]);

        Fournisseur::create($request->only('nom', 'description'));

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    // Modifier un fournisseur
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $request->validate([
            'nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('fournisseurs', 'nom')->ignore($fournisseur->id)
            ],
            'description' => 'nullable|string'
        ]);

        $fournisseur->update($request->only('nom', 'description'));

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur modifié avec succès.');
    }

    // Supprimer un fournisseur
    public function destroy(Fournisseur $fournisseur)
    {
        if ($fournisseur->approvisionnements()->exists()) {
            return redirect()->route('fournisseurs.index')
                ->with('error', 'Impossible de supprimer ce fournisseur car il possède des approvisionnements.');
        }

        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }
}
