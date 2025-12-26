@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Carte Profil -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">Mon Profil</h3>
                </div>
                <div class="card-body text-center">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}"
                             class="rounded-circle shadow mb-3"
                             width="150" height="150" style="object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle shadow mb-3 d-inline-flex align-items-center justify-content-center text-white"
                             style="width:150px;height:150px;font-size:60px;">
                            {{ Str::upper(substr($user->prenom ?? $user->name, 0, 1)) }}
                        </div>
                    @endif

                    <h4 class="mb-1">{{ $user->prenom ?? '' }} {{ $user->name }}</h4>
                    <p class="text-muted mb-3">
                        <strong>{{ $user->role === 'admin' ? 'Administrateur' : 'Étudiant' }}</strong>
                    </p>

                    <div class="row text-start mt-4">
                        <div class="col-sm-4 fw-bold">Email :</div>
                        <div class="col-sm-8">{{ $user->email }}</div>

                        @if($user->telephone)
                            <div class="col-sm-4 fw-bold mt-2">Téléphone :</div>
                            <div class="col-sm-8 mt-2">{{ $user->telephone }}</div>
                        @endif

                        <div class="col-sm-4 fw-bold mt-2">Inscrit le :</div>
                        <div class="col-sm-8 mt-2">{{ $user->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Carte Changement de mot de passe -->
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Changer mon mot de passe</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profil.update-password') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i> Mettre à jour le mot de passe
                        </button>
                    </form>

                    @if(session('success'))
                        <div class="alert alert-success mt-4">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection