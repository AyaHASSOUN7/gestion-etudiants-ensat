@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mt-5">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Détails de l'Étudiant</h3>
                </div>

                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($etudiant->photo)
                            <img src="{{ $etudiant->photo }}" alt="Photo de {{ $etudiant->prenom }} {{ $etudiant->nom }}"
                                 class="rounded-circle shadow" width="200" height="200" style="object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow"
                                 style="width: 200px; height: 200px;">
                                <i class="bi bi-person-fill text-secondary" style="font-size: 80px;"></i>
                            </div>
                            <p class="text-muted mt-3">Aucune photo</p>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Numéro Apogée :</div>
                        <div class="col-sm-8">{{ $etudiant->numero_appoge }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Nom :</div>
                        <div class="col-sm-8">{{ $etudiant->nom }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Prénom :</div>
                        <div class="col-sm-8">{{ $etudiant->prenom }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Email :</div>
                        <div class="col-sm-8">{{ $etudiant->email }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Téléphone :</div>
                        <div class="col-sm-8">{{ $etudiant->telephone ?? 'Non renseigné' }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Inscrit le :</div>
                        <div class="col-sm-8">{{ $etudiant->created_at->format('d/m/Y à H:i') }}</div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-sm-4 fw-bold">Dernière modification :</div>
                        <div class="col-sm-8">{{ $etudiant->updated_at->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>

                <div class="card-footer text-center">
                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection