@extends('layouts.professeur')
@section('title', 'Modifier la vidéo')

@section('content')
    <div class="card-pro p-4" style="max-width:700px;">
        <h5 class="fw-bold mb-4">✏️ Modifier la vidéo</h5>

        <!-- Formulaire avec data-chunk-url -->
        <form id="video-form" action="{{ route('professeur.videos.update', $video) }}"
            data-chunk-url="{{ route('professeur.videos.chunk-upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="video_path" id="videoPath">

            <!-- Titre -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Titre</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}"
                    required>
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

            <!-- Vidéo actuelle -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Vidéo actuelle</label>
                <div class="p-2 bg-light rounded">
                    <video src="{{ Storage::url($video->file_path) }}" controls class="w-100 rounded"
                        style="max-height:200px;"></video>
                    <small class="text-muted">Fichier : {{ basename($video->file_path) }}</small>
                </div>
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
                <input type="file" id="video_file" name="video_file" class="form-control" accept="video/*">
                <small class="text-muted">Laisse vide pour garder la vidéo actuelle. Max 200 Mo.</small>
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

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand" id="submitBtn">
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
            // ===== NIVEAUX ET FILIÈRES =====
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
                            if (stream.id == {{ old('stream_id', $video->stream_id) ?? 'null' }}) {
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

            // ===== CHUNKED UPLOAD =====
            const form = document.getElementById('video-form');
            if (!form) return;

            const fileInput = document.getElementById('video_file');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const progressDetails = document.getElementById('progressDetails');
            const fileName = document.getElementById('fileName');
            const submitBtn = document.getElementById('submitBtn');
            const videoPath = document.getElementById('videoPath');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            let isChunkUpload = false;

            fileInput.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) {
                    isChunkUpload = false;
                    return;
                }

                if (file.size > 200 * 1024 * 1024) {
                    alert('Le fichier est trop volumineux (max 200 Mo)');
                    this.value = '';
                    isChunkUpload = false;
                    return;
                }

                const validTypes = ['video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/webm'];
                if (!validTypes.includes(file.type)) {
                    alert('Format non autorisé. Utilise MP4, AVI, MOV ou MKV.');
                    this.value = '';
                    isChunkUpload = false;
                    return;
                }

                // Si le fichier fait plus de 10 Mo, on utilise le chunked upload
                if (file.size > 10 * 1024 * 1024) {
                    isChunkUpload = true;
                } else {
                    isChunkUpload = false;
                }
            });

            form.addEventListener('submit', async function(event) {
                const file = fileInput.files[0];

                // Pas de fichier sélectionné ou fichier < 10 Mo → soumission normale
                if (!file || file.size < 10 * 1024 * 1024) {
                    return true;
                }

                // Chunked upload pour les gros fichiers
                event.preventDefault();

                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span> Upload en cours...';

                progressContainer.style.display = 'block';
                fileName.textContent = file.name;

                try {
                    const uploader = new ChunkedUploader({
                        file: file,
                        uploadUrl: form.dataset.chunkUrl,
                        csrfToken: csrfToken,
                        chunkSize: 5 * 1024 * 1024,
                        onProgress: function(percent) {
                            progressBar.style.width = percent + '%';
                            progressText.textContent = percent + '%';
                            const loaded = (percent / 100) * file.size;
                            progressDetails.textContent =
                                Math.round(loaded / 1048576) + ' Mo / ' +
                                Math.round(file.size / 1048576) + ' Mo';
                            submitBtn.innerHTML = `Upload en cours... ${percent}%`;
                        },
                        onError: function(message) {
                            alert('Erreur : ' + message);
                            submitBtn.disabled = false;
                            submitBtn.innerHTML =
                                '<i class="bi bi-check-lg"></i> Enregistrer';
                        }
                    });

                    const finalPath = await uploader.start();

                    videoPath.value = finalPath;
                    fileInput.disabled = true;

                    const formData = new FormData(form);
                    formData.delete('video_file');
                    formData.append('video_path', finalPath);
                    formData.append('_method', 'PUT');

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
                        submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Enregistrer';
                    }
                } catch (err) {
                    console.error(err);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Enregistrer';
                }
            });
        });
    </script>

    <script src="{{ asset('js/chunked-uploader.js') }}"></script>
@endsection
