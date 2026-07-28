@extends('layouts.etudiant')
@section('title', 'Tableau de bord')

@section('content')
    <!-- Badges de niveau et filière -->
    <div class="card-pro p-3 mb-4">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <div>
                <span class="fw-semibold">📚 Niveau :</span>
                <span class="badge bg-primary px-3 py-2">
                    {{ $etudiant->level->name ?? 'Non défini' }}
                </span>
            </div>
            <div>
                <span class="fw-semibold">🔬 Filière :</span>
                <span class="badge px-3 py-2" style="background:{{ $etudiant->stream->color ?? '#6b7280' }}; color:#fff;">
                    {{ $etudiant->stream->name ?? 'Tronc commun' }}
                </span>
            </div>
            <div>
                <span class="fw-semibold">📅 Année :</span>
                <span class="badge bg-secondary px-3 py-2">{{ $etudiant->school_year ?? 'Non définie' }}</span>
            </div>
            @if ($etudiant->level_id && $etudiant->stream_id)
                <span class="badge bg-success px-3 py-2 ms-auto">
                    <i class="bi bi-check-circle"></i> Profil complet
                </span>
            @else
                <span class="badge bg-warning px-3 py-2 ms-auto">
                    <i class="bi bi-exclamation-triangle"></i> Profil incomplet
                </span>
            @endif
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#059669;"><i class="bi bi-camera-reels"></i></div>
                <div>
                    <div class="text-muted small">Vidéos disponibles</div>
                    <div class="fs-3 fw-bold">{{ $stats['videos'] ?? 0 }}</div>
                    <small class="text-muted">pour votre niveau</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#2563eb;"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="text-muted small">Devoirs à rendre</div>
                    <div class="fs-3 fw-bold">{{ $stats['homeworks'] ?? 0 }}</div>
                    <small class="text-muted">pour votre niveau</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#dc2626;"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="text-muted small">Devoirs rendus</div>
                    <div class="fs-3 fw-bold">{{ $stats['submissions'] ?? 0 }}</div>
                    <small class="text-muted">total</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières vidéos et devoirs -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-pro p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">📹 Dernières vidéos</h6>
                    <span class="badge bg-primary rounded-pill">{{ $recentVideos->count() }}</span>
                </div>
                @forelse($recentVideos as $video)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <span class="fw-semibold">{{ $video->title }}</span>
                            <br>
                            <small class="text-muted">
                                @if ($video->level)
                                    <span class="badge bg-primary">{{ $video->level->name }}</span>
                                @endif
                                @if ($video->stream)
                                    <span class="badge"
                                        style="background:{{ $video->stream->color ?? '#6b7280' }}; color:#fff;">
                                        {{ $video->stream->name }}
                                    </span>
                                @endif
                                @if (!$video->level && !$video->stream)
                                    <span class="badge bg-secondary">Tous niveaux</span>
                                @endif
                            </small>
                        </div>
                        <small class="text-muted">{{ $video->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-camera-reels d-block" style="font-size:2rem;"></i>
                        Aucune vidéo disponible pour votre niveau
                    </div>
                @endforelse
                @if ($recentVideos->count() > 0)
                    <div class="mt-2">
                        <a href="{{ route('etudiant.videos.index') }}" class="btn btn-sm btn-outline-primary w-100">
                            Voir toutes les vidéos <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-pro p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">📝 Derniers devoirs</h6>
                    <span class="badge bg-warning rounded-pill">{{ $recentHomeworks->count() }}</span>
                </div>
                @forelse($recentHomeworks as $hw)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <span class="fw-semibold">{{ $hw->title }}</span>
                            <br>
                            <small class="text-muted">
                                @if ($hw->level)
                                    <span class="badge bg-primary">{{ $hw->level->name }}</span>
                                @endif
                                @if ($hw->stream)
                                    <span class="badge"
                                        style="background:{{ $hw->stream->color ?? '#6b7280' }}; color:#fff;">
                                        {{ $hw->stream->name }}
                                    </span>
                                @endif
                                @if (!$hw->level && !$hw->stream)
                                    <span class="badge bg-secondary">Tous niveaux</span>
                                @endif
                                <i class="bi bi-calendar ms-2"></i>
                                Échéance : {{ $hw->due_date->format('d/m/Y') }}
                            </small>
                        </div>
                        <span class="badge bg-{{ $hw->due_date->isPast() ? 'danger' : 'success' }} rounded-pill">
                            {{ $hw->due_date->isPast() ? '⚠️ En retard' : 'À rendre' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-journal-text d-block" style="font-size:2rem;"></i>
                        Aucun devoir disponible pour votre niveau
                    </div>
                @endforelse
                @if ($recentHomeworks->count() > 0)
                    <div class="mt-2">
                        <a href="{{ route('etudiant.homeworks.index') }}" class="btn btn-sm btn-outline-primary w-100">
                            Voir tous les devoirs <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
