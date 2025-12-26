<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EtudiantController extends Controller
{
    /**
     * Liste des étudiants avec pagination
     */
    public function index()
    {
        $etudiants = Etudiant::orderBy('created_at', 'desc')->paginate(15);
        return view('etudiant.index', compact('etudiants'));
    }

    /**
     * Formulaire d'ajout
     */
    public function create()
    {
        return view('etudiant.create');
    }

    /**
     * Enregistrement d'un nouvel étudiant + upload photo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_appoge' => 'required|string|max:50|unique:etudiants,numero_appoge',
            'nom'           => 'required|string|max:255',
            'prenom'        => 'required|string|max:255',
            'email'         => 'required|email|unique:etudiants,email',
            'telephone'     => 'nullable|string|max:20',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // max 2MB
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            // Stocke la photo dans storage/app/public/etudiants
            $photoPath = $request->file('photo')->store('etudiants', 'public');
        }

        Etudiant::create(array_merge($validated, ['photo' => $photoPath]));

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant créé avec succès.');
    }

    /**
     * Détails d'un étudiant
     */
    public function show(Etudiant $etudiant)
    {
        return view('etudiant.show', compact('etudiant'));
    }

    /**
     * Formulaire de modification
     */
    public function edit(Etudiant $etudiant)
    {
        return view('etudiant.edit', compact('etudiant'));
    }

    /**
     * Mise à jour d'un étudiant + gestion photo
     */
    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'numero_appoge' => 'required|string|max:50|unique:etudiants,numero_appoge,' . $etudiant->id,
            'nom'           => 'required|string|max:255',
            'prenom'        => 'required|string|max:255',
            'email'         => 'required|email|unique:etudiants,email,' . $etudiant->id,
            'telephone'     => 'nullable|string|max:20',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $photoPath = $etudiant->photo; // Garde l'ancienne photo

        if ($request->hasFile('photo')) {
            // Supprime l'ancienne photo si elle existe
            if ($etudiant->photo) {
                Storage::disk('public')->delete($etudiant->photo);
            }

            // Upload la nouvelle
            $photoPath = $request->file('photo')->store('etudiants', 'public');
        }

        $etudiant->update(array_merge($validated, ['photo' => $photoPath]));

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant mis à jour avec succès.');
    }

    /**
     * Suppression d'un étudiant
     */
    public function destroy(Etudiant $etudiant)
    {
        // Supprime la photo du storage
        if ($etudiant->photo) {
            Storage::disk('public')->delete($etudiant->photo);
        }

        $etudiant->delete();

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant supprimé avec succès.');
    }
}