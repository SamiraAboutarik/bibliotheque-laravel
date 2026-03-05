<?php
namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Auteur;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::with('auteur')->orderBy('titre')->get();
        return view('livres.index', compact('livres'));
    }

    public function create()
    {
        $auteurs = Auteur::orderBy('nom')->get();
        return view('livres.create', compact('auteurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'     => 'required|min:2',
            'genre'     => 'required',
            'prix'      => 'required|numeric|min:0',
            'annee'     => 'required|integer|min:1900|max:2026',
            'auteur_id' => 'required|exists:auteurs,id',
        ]);

        Livre::create($request->all());

        return redirect()->route('livres.index')
                         ->with('success', '✅ Livre ajouté !');
    }

    public function edit(Livre $livre)
    {
        $auteurs = Auteur::orderBy('nom')->get();
        return view('livres.edit', compact('livre', 'auteurs'));
    }

    public function update(Request $request, Livre $livre)
    {
        $request->validate([
            'titre'     => 'required|min:2',
            'genre'     => 'required',
            'prix'      => 'required|numeric|min:0',
            'annee'     => 'required|integer|min:1900|max:2026',
            'auteur_id' => 'required|exists:auteurs,id',
        ]);

        $livre->update($request->all());

        return redirect()->route('livres.index')
                         ->with('success', '✅ Livre modifié !');
    }

    public function destroy(Livre $livre)
    {
        $livre->delete();
        return redirect()->route('livres.index')
                         ->with('success', '🗑️ Livre supprimé !');
    }
}