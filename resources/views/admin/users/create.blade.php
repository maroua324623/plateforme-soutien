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

                    <!-- Nom -->
                    <div class="mb-3">
                        <label class="form-label-modern">Nom complet</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control-modern @error('name') is-invalid @enderror" placeholder="Ex : Sarah Benali">
                        @error('name')
                            <div class="form-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label-modern">Adresse email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control-modern @error('email') is-invalid @enderror" placeholder="nom@exemple.com">
                        @error('email')
                            <div class="form-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Rôle -->
                    <div class="mb-3">
                        <label class="form-label-modern">Rôle</label>
                        <select name="role" id="roleSelect"
                            class="form-control-modern @error('role') is-invalid @enderror">
                            <option value="">-- Sélectionner un rôle --</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="professeur" {{ old('role') == 'professeur' ? 'selected' : '' }}>Professeur
                            </option>
                            <option value="etudiant" {{ old('role') == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                        </select>
                        @error('role')
                            <div class="form-error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ===== NIVEAU ET FILIÈRE (UNIQUEMENT POUR ÉTUDIANTS) ===== -->
                    <div id="academicFields" style="{{ old('role') == 'etudiant' ? 'display:block' : 'display:none' }}">
                        <hr class="my-4">
                        <p class="fw-semibold small text-muted mb-3"><i class="bi bi-mortarboard"></i> INFORMATIONS
                            SCOLAIRES</p>

                        <!-- Niveau -->
                        <div class="mb-3">
                            <label class="form-label-modern">Niveau</label>
                            <select name="level_id" id="levelSelect"
                                class="form-control-modern @error('level_id') is-invalid @enderror">
                                <option value="">-- Sélectionner un niveau --</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}"
                                        data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                                        {{ old('level_id') == $level->id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('level_id')
                                <div class="form-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Filière -->
                        <div class="mb-3" id="streamWrapper"
                            style="{{ old('level_id') ? 'display:block' : 'display:none' }}">
                            <label class="form-label-modern">Filière</label>
                            <select name="stream_id" id="streamSelect"
                                class="form-control-modern @error('stream_id') is-invalid @enderror">
                                <option value="">-- Sélectionner une filière --</option>
                                @foreach ($streams as $stream)
                                    <option value="{{ $stream->id }}"
                                        {{ old('stream_id') == $stream->id ? 'selected' : '' }}>
                                        {{ $stream->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('stream_id')
                                <div class="form-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="noStreamInfo" class="alert alert-light border small d-flex align-items-center gap-2"
                            style="{{ old('level_id') && \App\Models\Level::find(old('level_id')) && !\App\Models\Level::find(old('level_id'))->has_streams ? 'display:flex' : 'display:none' }}">
                            <i class="bi bi-info-circle text-primary"></i>
                            Ce niveau est un tronc commun, aucune filière n'est requise.
                        </div>
                    </div>

                    <!-- Mot de passe -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label-modern">Mot de passe</label>
                            <input type="password" name="password"
                                class="form-control-modern @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="form-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label-modern">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control-modern">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn-gradient"><i class="bi bi-check-lg"></i> Créer
                            l'utilisateur</button>
                        <a href="{{ route('admin.users.index') }}" class="btn-soft">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('roleSelect');
            const academicFields = document.getElementById('academicFields');
            const levelSelect = document.getElementById('levelSelect');
            const streamWrapper = document.getElementById('streamWrapper');
            const streamSelect = document.getElementById('streamSelect');
            const noStreamInfo = document.getElementById('noStreamInfo');

            // Afficher/masquer les champs scolaires selon le rôle
            if (roleSelect) {
                roleSelect.addEventListener('change', function() {
                    if (this.value === 'etudiant') {
                        academicFields.style.display = 'block';
                    } else {
                        academicFields.style.display = 'none';
                    }
                });
            }

            // Gestion dynamique des filières selon le niveau
            if (levelSelect) {
                levelSelect.addEventListener('change', function() {
                    const levelId = this.value;
                    const selectedOption = this.options[this.selectedIndex];
                    const hasStreams = selectedOption ? selectedOption.dataset.hasStreams === '1' : false;

                    streamSelect.innerHTML = '<option value="">-- Sélectionner une filière --</option>';
                    streamWrapper.style.display = 'none';
                    noStreamInfo.style.display = 'none';

                    if (!levelId) {
                        return;
                    }

                    if (!hasStreams) {
                        noStreamInfo.style.display = 'flex';
                        return;
                    }

                    streamWrapper.style.display = 'block';

                    fetch(`/api/levels/${levelId}/streams`)
                        .then(res => res.json())
                        .then(data => {
                            data.streams.forEach(stream => {
                                const opt = document.createElement('option');
                                opt.value = stream.id;
                                opt.textContent = stream.name;
                                streamSelect.appendChild(opt);
                            });
                        })
                        .catch(err => console.error('Erreur:', err));
                });

                // Initialiser si un niveau est déjà sélectionné
                if (levelSelect.value) {
                    levelSelect.dispatchEvent(new Event('change'));
                }
            }

            // Initialiser l'affichage des champs académiques si rôle déjà sélectionné
            if (roleSelect && roleSelect.value === 'etudiant') {
                academicFields.style.display = 'block';
            }
        });
    </script>
@endsection

