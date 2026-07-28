@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Administration</div>
        <h1 class="page-title">Modifier {{ $user->name }}</h1>
        <p class="page-subtitle">Mettez à jour les informations de ce compte.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-soft"><i class="bi bi-arrow-left"></i> Retour à la liste</a>
</div>

<div class="row justify-content-start">
    <div class="col-lg-7">
        <div class="form-panel">
            <div class="d-flex align-items-center gap-3 mb-4 pb-4" style="border-bottom:1px solid var(--border);">
                <div class="avatar-chip" style="width:56px;height:56px;font-size:1.2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <span class="badge-role role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label-modern">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control-modern @error('name') is-invalid @enderror">
                    @error('name') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-modern">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="form-control-modern @error('email') is-invalid @enderror">
                    @error('email') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-modern">Rôle</label>
                    <select name="role" class="form-control-modern @error('role') is-invalid @enderror">
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                        <option value="professeur" @selected(old('role', $user->role) === 'professeur')>Professeur</option>
                        <option value="etudiant" @selected(old('role', $user->role) === 'etudiant')>Étudiant</option>
                    </select>
                    @error('role') <div class="form-error-text">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-modern">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control-modern @error('password') is-invalid @enderror">
                        <div class="form-hint-text">Laisser vide pour ne pas changer</div>
                        @error('password') <div class="form-error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label-modern">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control-modern">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn-gradient"><i class="bi bi-check-lg"></i> Enregistrer les modifications</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-soft">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
