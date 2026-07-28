@extends('layouts.etudiant')
@section('title', 'Tableau de bord')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#059669;"><i class="bi bi-camera-reels"></i></div>
                <div>
                    <div class="text-muted small">Vidéos disponibles</div>
                    <div class="fs-3 fw-bold">{{ $stats['videos'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#2563eb;"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="text-muted small">Devoirs à rendre</div>
                    <div class="fs-3 fw-bold">{{ $stats['homeworks'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-wrap" style="background:#dc2626;"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="text-muted small">Devoirs rendus</div>
                    <div class="fs-3 fw-bold">{{ $stats['submissions'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-pro p-3">
                <h6 class="mb-3">📹 Dernières vidéos</h6>
                @forelse($recentVideos as $video)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $video->title }}</span>
                        <small class="text-muted">{{ $video->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <p class="text-muted">Aucune vidéo pour le moment.</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-pro p-3">
                <h6 class="mb-3">📝 Derniers devoirs</h6>
                @forelse($recentHomeworks as $hw)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $hw->title }}</span>
                        <small class="text-muted">Échéance : {{ $hw->due_date->format('d/m/Y') }}</small>
                    </div>
                @empty
                    <p class="text-muted">Aucun devoir pour le moment.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
