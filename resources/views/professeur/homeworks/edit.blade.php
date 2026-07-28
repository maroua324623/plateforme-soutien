@extends('layouts.professeur')
@section('title', 'Modifier le devoir')

@section('content')
    <div class="card-pro p-4" style="max-width:700px; margin:0 auto;">
        <h5 class="fw-bold mb-4">✏️ Modifier le devoir</h5>

        <form action="{{ route('professeur.homeworks.update', $homework) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $homework->title) }}"
                    required>
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $homework->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- ===== NIVEAU (NOUVEAU SYSTÈME) ===== -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Niveau</label>
                <select name="level_id" id="levelSelectEdit" class="form-select">
                    <option value="">-- Tous les niveaux --</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                            {{ old('level_id', $homework->level_id) == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
                @error('level_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- ===== FILIÈRE (NOUVEAU SYSTÈME) ===== -->
            <div class="mb-3" id="streamWrapperEdit"
                style="{{ old('level_id', $homework->level_id) ? 'display:block' : 'display:none' }}">
                <label class="form-label fw-semibold">Filière</label>
                <select name="stream_id" id="streamSelectEdit" class="form-select">
                    <option value="">-- Toutes les filières --</option>
                    @foreach ($streams as $stream)
                        <option value="{{ $stream->id }}"
                            {{ old('stream_id', $homework->stream_id) == $stream->id ? 'selected' : '' }}>
                            {{ $stream->name }}
                        </option>
                    @endforeach
                </select>
                @error('stream_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Date limite -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Date limite <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control"
                    value="{{ old('due_date', $homework->due_date ? $homework->due_date->format('Y-m-d') : '') }}"
                    required>
                @error('due_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Pièce jointe -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Pièce jointe</label>

                @if ($homework->file_path)
                    <div class="mb-2">
                        <a href="{{ Storage::url($homework->file_path) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-earmark-pdf"></i> Voir le fichier actuel
                        </a>
                    </div>
                @endif

                <input type="file" name="attachment" class="form-control">
                <small class="text-muted">Laisse vide pour garder le fichier actuel. Max 10 Mo.</small>
                @error('attachment')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-check-lg"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('professeur.homeworks.index') }}" class="btn btn-secondary">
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

                streamSelect.innerHTML = '<option value="">-- Toutes les filières --</option>';

                if (!levelId || !hasStreams) {
                    streamWrapper.style.display = 'none';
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
                            if (stream.id == {{ old('stream_id', $homework->stream_id) ?? 'null' }}) {
                                opt.selected = true;
                            }
                            streamSelect.appendChild(opt);
                        });
                    })
                    .catch(error => console.error('Erreur:', error));
            }

            levelSelect.addEventListener('change', updateStreams);

            if (levelSelect.value) {
                updateStreams();
            }
        });
    </script>
@endsection
