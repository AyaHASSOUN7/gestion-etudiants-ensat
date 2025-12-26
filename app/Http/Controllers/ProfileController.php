<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Afficher le profil personnel de l'étudiant connecté
     */
    public function show()
    {
        $user = Auth::user(); // Récupère l'utilisateur connecté (admin ou étudiant)
        
        return view('etudiant.profil', compact('user'));    }

    /**
     * Permettre à l'étudiant de changer son mot de passe
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        // Vérifier que le mot de passe actuel est correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.'
            ]);
        }

        // Mettre à jour le mot de passe
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->password = Hash::make($request->password);
        $user->save(); // Maintenant reconnu

    return back()->with('success', 'Mot de passe changé avec succès !');
    }
}