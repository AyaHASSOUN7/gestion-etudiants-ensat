<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Auth as FirebaseAuth; // Utilisation du contrat correct
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FirebaseAuthController extends Controller
{
    protected FirebaseAuth $auth;

    public function __construct(FirebaseAuth $auth)
    {
        $this->auth = $auth;
    }

    public function login(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        try {
            // 1. Vérifier le token Firebase
            $verifiedIdToken = $this->auth->verifyIdToken($request->token);
            $uid = $verifiedIdToken->claims()->get('sub');

            // 2. Récupérer l'utilisateur Firebase
            $firebaseUser = $this->auth->getUser($uid);
            
            // 3. Logique pour extraire le prénom et le nom
            // Firebase renvoie souvent un seul "displayName" (ex: "Taeya Space")
            $fullName = $firebaseUser->displayName ?? 'Utilisateur Google';
            $nameParts = explode(' ', $fullName, 2);
            $prenom = $nameParts[0]; // "Taeya"
            $nom = $nameParts[1] ?? 'Google'; // "Space" ou valeur par défaut

            // 4. Créer ou mettre à jour l'utilisateur Laravel
            // Correction de l'erreur SQLSTATE[HY000]: Field 'prenom' doesn't have a default value
            $user = User::updateOrCreate(
                ['email' => $firebaseUser->email],
                [
                    'name' => $nom,
                    'prenom' => $prenom, // On remplit enfin le champ obligatoire
                    'email' => $firebaseUser->email,
                    'password' => Hash::make(Str::random(16)), 
                ]
            );

            // 5. Connexion Laravel
            Auth::login($user);

            return response()->json([
                'success' => true,
                'redirect' => route('dashboard') // Assurez-vous que cette route existe
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Firebase authentication failed',
                'message' => $e->getMessage()
            ], 401);
        }
    }
}