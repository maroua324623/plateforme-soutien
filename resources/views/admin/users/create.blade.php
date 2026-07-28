@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Administration</div>
        <h1 class="page-title">Créer un utilisateur</h1>
        <p class="page-subtitle">Ajoutez un professeur, un étudiant ou un administrateur.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-soft"><i class="bi bi-arrow-left"></i> Retour à la liste</a>
</div>

<div class="row justify-content-start">
    <div class="col-lg-7">
        <div class="form-panel">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label-modern">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control-modern @error('name') is-invalid @enderror"
                           placeholder="Ex : Sarah Benali">
                    @error('name') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-modern">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control-modern @error('email') is-invalid @enderror"
                           placeholder="nom@exemple.com">
                    @error('email') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-modern">Rôle</label>
                    <select name="role" class="form-control-modern @error('role') is-invalid @enderror">
                        <option value="">-- Sélectionner un rôle --</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        <option value="professeur" @selected(old('role') === 'professeur')>Professeur</option>
                        <option value="etudiant" @selected(old('role') === 'etudiant')>Étudiant</option>
                    </select>
                    @error('role') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-modern">Mot de passe</label>
                        <input type="password" name="password"
                               class="form-control-modern @error('password') is-invalid @enderror">
                        @error('password') <div class="form-error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label-modern">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control-modern">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn-gradient"><i class="bi bi-check-lg"></i> Créer l'utilisateur</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-soft">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
