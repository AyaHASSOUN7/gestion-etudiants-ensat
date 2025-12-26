<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;

class UserController extends BaseController
{
    public function __construct()
    {
        // Protéger toutes les routes par auth; réserver certaines aux admins
        $this->middleware('auth');
        $this->middleware('check.role:admin')->only(['index', 'destroy']);
    }

    /**
     * Liste paginée des utilisateurs (admin uniquement).
     */
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->string('q');
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('prenom', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Affiche le profil d'un utilisateur (lui-même ou admin).
     */
    public function show(User $user): View
    {
        $current = Auth::user();
        if ($current->id !== $user->id && $current->role !== 'admin') {
            abort(403);
        }

        return view('users.show', compact('user'));
    }

    /**
     * Met à jour un utilisateur (lui-même ou admin). Les admins peuvent modifier le rôle.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $current = Auth::user();
        if ($current->id !== $user->id && $current->role !== 'admin') {
            abort(403);
        }

        $rules = [
            'name' => ['sometimes', 'string', 'max:255'],
            'prenom' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'photo' => ['sometimes', 'nullable', 'string', 'max:2048'],
        ];

        // Autoriser la mise à jour du rôle uniquement pour un admin
        if ($current->role === 'admin') {
            $rules['role'] = ['sometimes', 'in:admin,etudiant'];
        }

        $data = $request->validate($rules);

        $user->fill($data);
        $user->save();

        return back()->with('status', 'Utilisateur mis à jour.');
    }

    /**
     * Supprime un utilisateur (admin uniquement). Empêche la suppression de soi-même par sécurité.
     */
    public function destroy(User $user): RedirectResponse
    {
        $current = Auth::user();
        if ($current->role !== 'admin') {
            abort(403);
        }
        if ($current->id === $user->id) {
            return back()->withErrors(['user' => "Vous ne pouvez pas supprimer votre propre compte."]);
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Utilisateur supprimé.');
    }
}
