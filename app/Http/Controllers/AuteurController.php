<?php
namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    public function index()
    {
        $auteurs = Auteur::withCount('livres')->orderBy('nom')->get();
        return view('auteurs.index', compact('auteurs'));
    }

    public function create()
    {
        return view('auteurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|min:2',
            'prenom'      => 'required|min:2',
            'nationalite' => 'required|min:2',
        ]);

        Auteur::create($request->all());

        return redirect()->route('auteurs.index')
                         ->with('success', '✅ Auteur ajouté !');
    }

    public function edit(Auteur $auteur)
    {
        return view('auteurs.edit', compact('auteur'));
    }

    public function update(Request $request, Auteur $auteur)
    {
        $request->validate([
            'nom'         => 'required|min:2',
            'prenom'      => 'required|min:2',
            'nationalite' => 'required|min:2',
        ]);

        $auteur->update($request->all());

        return redirect()->route('auteurs.index')
                         ->with('success', '✅ Auteur modifié !');
    }

    public function destroy(Auteur $auteur)
    {
        $auteur->delete(); // Supprime aussi les livres (cascade)
        return redirect()->route('auteurs.index')
                         ->with('success', '🗑️ Auteur supprimé !');
    }
}