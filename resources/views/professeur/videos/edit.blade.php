@extends('layouts.professeur')
@section('title', 'Modifier la vidéo')

@section('content')
    <div class="card-pro p-4" style="max-width:700px;">
        <h5 class="fw-bold mb-4">✏️ Modifier la vidéo</h5>

        <form action="{{ route('professeur.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Titre</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}" required>
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $video->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Niveau -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Niveau</label>
                <select name="level_id" id="levelSelectEdit" class="form-select">
                    <option value="">-- Tous les niveaux --</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                            {{ old('level_id', $video->level_id) == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
                @error('level_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Filière -->
            <div class="mb-3" id="streamWrapperEdit"
                style="{{ old('level_id', $video->level_id) ? 'display:block' : 'display:none' }}">
                <label class="form-label fw-semibold">Filière</label>
                <select name="stream_id" id="streamSelectEdit" class="form-select">
                    <option value="">-- Toutes les filières --</option>
                    @foreach ($streams as $stream)
                        <option value="{{ $stream->id }}"
                            {{ old('stream_id', $video->stream_id) == $stream->id ? 'selected' : '' }}>
                            {{ $stream->name }}
                        </option>
                    @endforeach
                </select>
                @error('stream_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Remplacer la vidéo -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Remplacer la vidéo (optionnel)</label>
                <input type="file" name="video_file" class="form-control" accept="video/*">
                <small class="text-muted">Laisse vide pour garder la vidéo actuelle.</small>
                @error('video_file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-check-lg"></i> Enregistrer
                </button>
                <a href="{{ route('professeur.videos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const levelSelect = document.getElementById('levelSelectEdit');
            const streamWrapper = document.getElementById('streamWrapperEdit');
            const streamSelect = document.getElementById('streamSelectEdit');

            function updateStreams() {
                const selectedOption = levelSelect.options[levelSelect.selectedIndex];
                const hasStreams = selectedOption ? selectedOption.dataset.hasStreams === '1' : false;
                const levelId = levelSelect.value;

                // Vider les options
                streamSelect.innerHTML = '<option value="">-- Toutes les filières --</option>';

                if (!levelId || !hasStreams) {
                    streamWrapper.style.display = 'none';
                    return;
                }

                streamWrapper.style.display = 'block';

                // Charger les filières via l'API
                fetch(`/api/levels/${levelId}/streams`)
                    .then(res => res.json())
                    .then(data => {
                        // Garder l'option "Toutes les filières"
                        // Ajouter les filières
                        data.streams.forEach(stream => {
                            const opt = document.createElement('option');
                            opt.value = stream.id;
                            opt.textContent = stream.name;
                            // Sélectionner si c'est la valeur actuelle
                            if (stream.id == {{ old('stream_id', $video->stream_id) ?? 'null' }}) {
                                opt.selected = true;
                            }
                            streamSelect.appendChild(opt);
                        });
                    })
                    .catch(error => console.error('Erreur:', error));
            }

            levelSelect.addEventListener('change', updateStreams);

            // Initialiser au chargement
            if (levelSelect.value) {
                updateStreams();
            }
        });
    </script>
@endsection
