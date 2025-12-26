@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier l'Étudiant</h1>

    <form action="{{ route('etudiants.update', $etudiant) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Même champs que create, avec value="{{ old('nom', $etudiant->nom) }}" -->
        <div class="mb-3">
            <label>Numéro Apogée</label>
            <input type="text" name="numero_appoge" value="{{ $etudiant->numero_appoge }}" class="form-control" required>
        </div>
        <!-- ... autres champs ... -->

        <div class="mb-3">
            <label>Photo actuelle</label><br>
            @if($etudiant->photo)
                <img src="{{ $etudiant->photo }}" alt="Photo" class="rounded mb-2" width="150">
            @else
                <p class="text-muted">Aucune photo</p>
            @endif
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection