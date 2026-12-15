<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApprovisionnementController extends Controller
{
    // Afficher tous les approvisionnements
    public function index()
    {
        $approvisionnements = Approvisionnement::with('fournisseur')->get();

        return view('approvisionnements.index', compact('approvisionnements'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $fournisseurs = Fournisseur::all();

        return view('approvisionnements.create', compact('fournisseurs'));
    }

    // Enregistrer un approvisionnement
    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|max:100|unique:approvisionnements,reference',
            'date_livraison' => 'required|date',
            'fournisseur_id' => 'required|exists:fournisseurs,id'
        ], [
            'reference.unique' => 'Cette référence existe déjà.'
        ]);

        Approvisionnement::create([
            'reference' => $request->reference,
            'dateLivraison' => $request->date_livraison,
            'fournisseur_id' => $request->fournisseur_id
        ]);

        return redirect()->route('approvisionnements.index')
            ->with('success', 'Approvisionnement ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(Approvisionnement $approvisionnement)
    {
        $fournisseurs = Fournisseur::all();

        return view('approvisionnements.edit', compact(
            'approvisionnement',
            'fournisseurs'
        ));
    }

    // Modifier un approvisionnement
    public function update(Request $request, Approvisionnement $approvisionnement)
    {
        $request->validate([
            'reference' => [
                'required',
                'string',
                'max:100',
                Rule::unique('approvisionnements', 'reference')
                    ->ignore($approvisionnement->id)
            ],
            'date_livraison' => 'required|date',
            'fournisseur_id' => 'required|exists:fournisseurs,id'
        ], [
            'reference.unique' => 'Cette référence existe déjà.'
        ]);

        $approvisionnement->update([
            'reference' => $request->reference,
            'dateLivraison' => $request->date_livraison,
            'fournisseur_id' => $request->fournisseur_id
        ]);

        return redirect()->route('approvisionnements.index')
            ->with('success', 'Approvisionnement modifié avec succès.');
    }

    // Supprimer un approvisionnement
    public function destroy(Approvisionnement $approvisionnement)
    {
        $approvisionnement->delete();

        return redirect()->route('approvisionnements.index')
            ->with('success', 'Approvisionnement supprimé avec succès.');
    }
}
