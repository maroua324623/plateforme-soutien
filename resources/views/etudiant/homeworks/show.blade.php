@extends('layouts.etudiant')
@section('title', $homework->title)

@section('content')
    <div class="row g-4">
        <!-- Colonne de gauche : Détails du devoir -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h3 class="fw-bold mb-0">{{ $homework->title }}</h3>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                        📅 {{ $homework->due_date->format('d/m/Y') }}
                    </span>
                </div>

                <p class="text-muted">{{ $homework->description }}</p>

                <hr>

                <div class="d-flex gap-3 flex-wrap">
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                        🏫 {{ $homework->schoolClass->name ?? '—' }}
                    </span>
                    @if ($homework->file_path)
                        <a href="{{ Storage::url($homework->file_path) }}" target="_blank"
                            class="btn btn-outline-primary btn-sm rounded-pill px-4">
                            📎 Télécharger le sujet
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Colonne de droite : État du devoir -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">📝 Mon devoir</h5>

                @if ($submission)
                    <!-- Si le devoir est rendu -->
                    <div class="text-center mb-3">
                        <span class="badge bg-success px-3 py-2 rounded-pill">
                            ✅ Rendu le {{ $submission->created_at->format('d/m/Y à H:i') }}
                        </span>
                    </div>

                    @if ($submission->grade !== null)
                        <!-- Note -->
                        <div class="text-center py-3">
                            <div class="display-1 fw-bold text-primary">{{ $submission->grade }}</div>
                            <span class="text-muted">sur 20</span>
                        </div>

                        <!-- Feedback -->
                        @if ($submission->feedback)
                            <div class="bg-light p-3 rounded-3 mt-2">
                                <strong class="text-muted">💬 Feedback</strong>
                                <p class="mb-0 mt-1">{{ $submission->feedback }}</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-3">
                            <div class="text-warning">
                                ⏳ En attente de correction
                            </div>
                        </div>
                    @endif

                    <!-- Lien vers le fichier rendu -->
                    @if ($submission->file_path)
                        <div class="mt-3">
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank"
                                class="btn btn-outline-secondary btn-sm w-100 rounded-pill">
                                📎 Voir mon fichier rendu
                            </a>
                        </div>
                    @endif
                @else
                    <!-- Formulaire pour rendre le devoir -->
                    <form action="{{ route('etudiant.homeworks.submit', $homework) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fichier (PDF, Word, max 5 Mo)</label>
                            <input type="file" name="file" class="form-control rounded-pill" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Commentaire</label>
                            <textarea name="comment" class="form-control rounded-3" rows="3" placeholder="Optionnel"></textarea>
                        </div>
                        <button class="btn btn-success w-100 rounded-pill py-2 fw-bold">
                            📤 Rendre le devoir
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
