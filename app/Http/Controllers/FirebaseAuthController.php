<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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
            // Vérifier le token Firebase
            $verifiedIdToken = $this->auth->verifyIdToken($request->token);
            $uid = $verifiedIdToken->claims()->get('sub');

            // Récupérer l'utilisateur Firebase
            $firebaseUser = $this->auth->getUser($uid);

            // Créer ou récupérer l'utilisateur Laravel
            $user = User::updateOrCreate(
                ['email' => $firebaseUser->email],
                [
                    'name' => $firebaseUser->displayName ?? 'Utilisateur Google',
                    'password' => bcrypt(uniqid()), // mot de passe fictif
                ]
            );

            // Connexion Laravel
            Auth::login($user);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Firebase authentication failed',
                'message' => $e->getMessage()
            ], 401);
        }
    }
}
