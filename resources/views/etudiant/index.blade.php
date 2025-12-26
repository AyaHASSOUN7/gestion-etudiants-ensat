@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Titre + Bouton Ajouter -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1 class="h3 fw-bold text-dark">Gestion des Étudiants</h1>
        <a href="{{ route('etudiants.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="bi bi-plus-circle me-2"></i> Ajouter un étudiant
        </a>
    </div>

    <!-- Message success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Carte principale -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0 text-center fw-bold">Liste des Étudiants</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr class="text-uppercase small text-muted">
                            <th class="text-center">Photo</th>
                            <th>Numéro Apogée</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th class="text-center">Créé le</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiants as $etudiant)
                            <tr>
                                <td class="text-center py-3">
                                    @if($etudiant->photo)
                                        <img src="{{ asset('storage/' . $etudiant->photo) }}"
                                             alt="Photo"
                                             class="rounded-circle shadow-sm"
                                             width="70" height="70" style="object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white mx-auto"
                                             style="width:70px;height:70px;font-size:28px;">
                                            {{ Str::upper(substr($etudiant->prenom, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $etudiant->numero_appoge }}</td>
                                <td>{{ $etudiant->nom }}</td>
                                <td>{{ $etudiant->prenom }}</td>
                                <td>{{ $etudiant->email }}</td>
                                <td>{{ $etudiant->telephone ?? '-' }}</td>
                                <td class="text-center text-muted small">
                                    {{ $etudiant->created_at->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('etudiants.edit', $etudiant) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Modifier">
                                            <i class="bi bi-pencil-fill"></i> Éditer
                                        </a>
                                        <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Supprimer"
                                                    onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">
                                                <i class="bi bi-trash-fill"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">Aucun étudiant enregistré pour le moment</h5>
                                    <p class="text-muted">Cliquez sur "Ajouter un étudiant" pour commencer.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($etudiants->hasPages())
            <div class="card-footer bg-white border-top-0">
                {{ $etudiants->links('vendor.pagination.bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection