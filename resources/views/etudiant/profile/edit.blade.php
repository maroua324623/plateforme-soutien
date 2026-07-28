@extends('layouts.etudiant')
@section('title', 'Mon profil')

@section('content')
    <div class="row g-4">
        <!-- ===== COLONNE DE GAUCHE ===== -->
        <div class="col-md-4">
            <!-- Photo de profil -->
            <div class="card-pro p-4 text-center">
                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=059669&color=fff&size=200' }}"
                    class="rounded-circle mb-3 shadow-sm" width="140" height="140" style="object-fit:cover;">

                <h6 class="mb-0 fw-bold">{{ $user->name }}</h6>
                <small class="text-muted">Étudiant</small>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                    @csrf @method('PATCH')
                    <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*"
                        onchange="this.form.submit()">
                    <label for="avatarInput" class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-camera"></i> Changer la photo
                    </label>
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <input type="hidden" name="email" value="{{ $user->email }}">
                </form>
            </div>

            <!-- ===== NIVEAU ET FILIÈRE (BADGES) ===== -->
            <div class="card-pro p-3 mt-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-mortarboard"></i> Niveau et Filière</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-primary px-3 py-2">
                        📚 {{ $user->level->name ?? 'Non défini' }}
                    </span>
                    <span class="badge px-3 py-2" style="background:{{ $user->stream->color ?? '#6b7280' }}; color:#fff;">
                        🔬 {{ $user->stream->name ?? 'Tronc commun' }}
                    </span>
                    <span class="badge bg-secondary px-3 py-2">
                        📅 {{ $user->school_year ?? 'Non définie' }}
                    </span>
                </div>
            </div>

            <!-- ===== STATISTIQUES ===== -->
            <div class="card-pro p-3 mt-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up"></i> Mes statistiques</h6>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="text-muted small">Devoirs rendus</span>
                    <strong>{{ \App\Models\HomeworkSubmission::where('student_id', $user->id)->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted small">Moyenne générale</span>
                    <strong>{{ number_format(\App\Models\HomeworkSubmission::where('student_id', $user->id)->whereNotNull('grade')->avg('grade'), 1) ?: '—' }}/20</strong>
                </div>
            </div>
        </div>

        <!-- ===== COLONNE DE DROITE ===== -->
        <div class="col-md-8">
            <!-- ===== INFORMATIONS PERSONNELLES ===== -->
            <div class="card-pro p-4 mb-3">
                <h6 class="fw-bold mb-3">Informations personnelles</h6>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $user->name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}">
                        </div>

                        <!-- ===== NIVEAU (SELECT) ===== -->
                        <div class="col-md-6">
                            <label class="form-label">Niveau</label>
                            <select name="level_id" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}"
                                        {{ $user->level_id == $level->id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ===== FILIÈRE (SELECT) ===== -->
                        <div class="col-md-6">
                            <label class="form-label">Filière</label>
                            <select name="stream_id" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($streams as $stream)
                                    <option value="{{ $stream->id }}"
                                        {{ $user->stream_id == $stream->id ? 'selected' : '' }}>
                                        {{ $stream->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bio / présentation</label>
                            <textarea name="bio" class="form-control" rows="3" placeholder="Parlez un peu de vous...">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>

                    <button class="btn btn-brand mt-3">Enregistrer les modifications</button>
                </form>
            </div>

            <!-- ===== SÉCURITÉ ===== -->
            <div class="card-pro p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock"></i> Sécurité</h6>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirmer</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-outline-dark mt-3">Modifier le mot de passe</button>
                </form>
            </div>
        </div>
    </div>
@endsection
