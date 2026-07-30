@extends('layouts.professeur')
@section('title', 'Nouvelle vidéo')

@section('content')
    <div class="card-pro p-4" style="max-width:700px; margin:0 auto;">
        <h5 class="mb-3">📹 Publier une nouvelle vidéo</h5>

        <!-- Formulaire avec data-chunk-url -->
        <form id="video-form" action="{{ route('professeur.videos.store') }}"
            data-chunk-url="{{ route('professeur.videos.chunk-upload') }}" method="POST">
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

            <!-- Niveau -->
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

            <!-- Filière -->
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

            <!-- Fichier vidéo (chunked upload) -->
            <div class="mb-3">
                <label class="form-label">Fichier vidéo <span class="text-danger">*</span> (max 200 Mo)</label>
                <input type="file" id="video_file" name="video_file" accept="video/mp4,video/quicktime,video/x-msvideo"
                    class="form-control" required>
                <small class="text-muted">Formats acceptés : MP4, AVI, QuickTime</small>
                @error('video_file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Barre de progression -->
            <div class="mb-3" id="progressContainer" style="display:none;">
                <div class="d-flex justify-content-between">
                    <span class="text-muted small" id="fileName"></span>
                    <span class="text-muted small" id="progressText">0%</span>
                </div>
                <div class="progress" style="height:25px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="progressBar"
                        style="width:0%;">
                    </div>
                </div>
                <div class="mt-1">
                    <small class="text-muted" id="progressDetails"></small>
                </div>
            </div>

            <!-- Boutons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand" id="submitBtn">
                    <i class="bi bi-cloud-upload"></i> Publier la vidéo
                </button>
                <a href="{{ route('professeur.videos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/chunked-uploader.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('video-form');
            if (!form) return;

            const fileInput = document.getElementById('video_file');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const progressDetails = document.getElementById('progressDetails');
            const fileName = document.getElementById('fileName');
            const submitBtn = document.getElementById('submitBtn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            // ===== NIVEAUX ET FILIÈRES =====
            const levelSelect = document.getElementById('levelSelectProf');
            const streamWrapper = document.getElementById('streamWrapperProf');
            const streamSelect = document.getElementById('streamSelectProf');

            function loadStreams(levelId, hasStreams) {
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
                    .catch(error => console.error('Erreur :', error));
            }

            levelSelect.addEventListener('change', function() {
                const levelId = this.value;
                const hasStreams = this.options[this.selectedIndex]?.dataset.hasStreams === '1';
                loadStreams(levelId, hasStreams);
            });

            if (levelSelect.value) {
                const hasStreams = levelSelect.options[levelSelect.selectedIndex]?.dataset.hasStreams === '1';
                loadStreams(levelSelect.value, hasStreams);
            }

            // ===== CHUNKED UPLOAD =====
            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const file = fileInput.files[0];
                if (!file) {
                    alert('Veuillez sélectionner une vidéo.');
                    return;
                }

                // Désactiver le bouton
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span> Upload en cours...';

                // Afficher la progression
                progressContainer.style.display = 'block';
                fileName.textContent = file.name;

                try {
                    const uploader = new ChunkedUploader({
                        file: file,
                        uploadUrl: form.dataset.chunkUrl,
                        csrfToken: csrfToken,
                        chunkSize: 5 * 1024 * 1024, // 5 Mo
                        onProgress: (percent) => {
                            progressBar.style.width = percent + '%';
                            progressText.textContent = percent + '%';
                            const loaded = (percent / 100) * file.size;
                            progressDetails.textContent =
                                Math.round(loaded / 1048576) + ' Mo / ' +
                                Math.round(file.size / 1048576) + ' Mo';
                            submitBtn.innerHTML = `Upload en cours... ${percent}%`;
                        },
                        onError: (message) => {
                            alert('Erreur : ' + message);
                            submitBtn.disabled = false;
                            submitBtn.innerHTML =
                                '<i class="bi bi-cloud-upload"></i> Publier la vidéo';
                        }
                    });

                    const finalPath = await uploader.start();

                    // Envoyer le formulaire final
                    const formData = new FormData(form);
                    formData.delete('video_file');
                    formData.append('video_path', finalPath);

                    const finalResponse = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    });

                    if (finalResponse.redirected) {
                        window.location.href = finalResponse.url;
                    } else if (finalResponse.ok) {
                        window.location.reload();
                    } else {
                        alert("La vidéo a été uploadée mais l'enregistrement a échoué.");
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="bi bi-cloud-upload"></i> Publier la vidéo';
                    }
                } catch (err) {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-cloud-upload"></i> Publier la vidéo';
                }
            });
        });
    </script>
@endsection
