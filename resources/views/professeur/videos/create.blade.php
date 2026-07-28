@extends('layouts.professeur')
@section('title', 'Nouvelle vidéo')

@section('content')
    <div class="card-pro p-4" style="max-width:700px; margin:0 auto;">
        <h5 class="mb-3">📹 Publier une nouvelle vidéo</h5>

        <form action="{{ route('professeur.videos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Titre -->
            <div class="mb-3">
                <label class="form-label">Titre <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- ===== NIVEAU ===== -->
            <div class="mb-3">
                <label class="form-label">Niveau <span class="text-muted">(laisser vide = visible par tous)</span></label>
                <select name="level_id" id="levelSelectProf" class="form-select">
                    <option value="">-- Tous les niveaux --</option>
                    @foreach (\App\Models\Level::orderBy('order')->get() as $level)
                        <option value="{{ $level->id }}" data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                            {{ old('level_id') == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
                @error('level_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- ===== FILIÈRE (dynamique) ===== -->
            <div class="mb-3" id="streamWrapperProf" style="display:none;">
                <label class="form-label">Filière <span class="text-muted">(laisser vide = toutes les
                        filières)</span></label>
                <select name="stream_id" id="streamSelectProf" class="form-select">
                    <option value="">-- Toutes les filières --</option>
                </select>
                @error('stream_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- ===== FICHIER VIDÉO ===== -->
            <div class="mb-3">
                <label class="form-label">Fichier vidéo <span class="text-danger">*</span> (max 200 Mo)</label>
                <input type="file" name="video_file" class="form-control" accept="video/*" required>
                <small class="text-muted">Formats acceptés : MP4, AVI, QuickTime</small>
                @error('video_file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-cloud-upload"></i> Publier la vidéo
                </button>
                <a href="{{ route('professeur.videos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- ===== SCRIPT POUR LA GESTION DYNAMIQUE DES FILIÈRES ===== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const levelSelect = document.getElementById('levelSelectProf');
            const streamWrapper = document.getElementById('streamWrapperProf');
            const streamSelect = document.getElementById('streamSelectProf');

            function loadStreams(levelId, hasStreams) {
                // Réinitialiser les options
                streamSelect.innerHTML = '<option value="">-- Toutes les filières --</option>';

                if (!levelId || !hasStreams) {
                    streamWrapper.style.display = 'none';
                    return;
                }

                streamWrapper.style.display = 'block';

                fetch(`/api/levels/${levelId}/streams`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.streams && data.streams.length > 0) {
                            data.streams.forEach(stream => {
                                const opt = document.createElement('option');
                                opt.value = stream.id;
                                opt.textContent = stream.name;
                                streamSelect.appendChild(opt);
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors du chargement des filières :', error);
                    });
            }

            levelSelect.addEventListener('change', function() {
                const levelId = this.value;
                const hasStreams = this.options[this.selectedIndex]?.dataset.hasStreams === '1';
                loadStreams(levelId, hasStreams);
            });

            // Initialisation au chargement de la page
            if (levelSelect.value) {
                const hasStreams = levelSelect.options[levelSelect.selectedIndex]?.dataset.hasStreams === '1';
                loadStreams(levelSelect.value, hasStreams);
            }
        });
    </script>
@endsection
