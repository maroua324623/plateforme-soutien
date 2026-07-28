@extends('layouts.professeur')
@section('title', 'Mes vidéos')

@section('content')
    <!-- ===== FILTRES ===== -->
    <form method="GET" class="card-pro p-3 mb-3 d-flex flex-row gap-2 flex-wrap align-items-end">
        <div>
            <label class="form-label small fw-semibold">Recherche</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width:250px;"
                placeholder="Rechercher un titre...">
        </div>

        <div>
            <label class="form-label small fw-semibold">Niveau</label>
            <select name="level_id" class="form-select" style="max-width:200px;">
                <option value="">Tous les niveaux</option>
                @foreach (\App\Models\Level::orderBy('order')->get() as $level)
                    <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>
                        {{ $level->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label small fw-semibold">Filière</label>
            <select name="stream_id" class="form-select" style="max-width:200px;">
                <option value="">Toutes les filières</option>
                @foreach (\App\Models\Stream::orderBy('name')->get() as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label small fw-semibold">Trier par</label>
            <select name="sort" class="form-select" style="max-width:180px;">
                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récent</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus ancien</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-brand"><i class="bi bi-search"></i> Filtrer</button>
            <a href="{{ route('professeur.videos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Réinitialiser
            </a>
        </div>
    </form>

    <!-- Bouton Nouvelle vidéo -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('professeur.videos.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Nouvelle vidéo
        </a>
    </div>

    <!-- Liste des vidéos -->
    <div class="row g-3">
        @forelse($videos as $video)
            <div class="col-md-4">
                <div class="card-pro p-3 h-100">
                    <video src="{{ Storage::url($video->file_path) }}" controls class="w-100 rounded-3 mb-2"
                        style="height:160px; object-fit:cover;"></video>

                    <h6>{{ $video->title }}</h6>
                    <p class="text-muted small">{{ Str::limit($video->description, 80) }}</p>

                    <!-- Badges Niveau et Filière -->
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @if ($video->level)
                            <span class="badge bg-primary">{{ $video->level->name }}</span>
                        @endif
                        @if ($video->stream)
                            <span class="badge" style="background:{{ $video->stream->color ?? '#6b7280' }}; color:#fff;">
                                {{ $video->stream->name }}
                            </span>
                        @endif
                        @if (!$video->level && !$video->stream)
                            <span class="badge bg-secondary">Tous niveaux</span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark">{{ $video->schoolClass->name ?? '—' }}</span>
                        <div class="d-flex gap-1">
                            <a href="{{ route('professeur.videos.edit', $video) }}"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('professeur.videos.destroy', $video) }}" method="POST"
                                onsubmit="return confirm('Supprimer cette vidéo ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-camera-reels" style="font-size:3rem; display:block; margin-bottom:1rem;"></i>
                    Aucune vidéo publiée.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $videos->appends(request()->query())->links() }}</div>
@endsection
