@extends('layouts.professeur')
@section('title', 'Devoirs')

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
            <a href="{{ route('professeur.homeworks.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Réinitialiser
            </a>
        </div>
    </form>

    <!-- Bouton Nouveau devoir -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('professeur.homeworks.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg"></i> Nouveau devoir
        </a>
    </div>

    <!-- Liste des devoirs -->
    <div class="row g-3">
        @forelse($homeworks as $hw)
            <div class="col-md-4">
                <div class="card-pro p-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6>{{ $hw->title }}</h6>
                        <p class="text-muted small">{{ Str::limit($hw->description, 80) }}</p>

                        <!-- Badges Niveau et Filière -->
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            @if ($hw->level)
                                <span class="badge bg-primary">{{ $hw->level->name }}</span>
                            @endif
                            @if ($hw->stream)
                                <span class="badge" style="background:{{ $hw->stream->color ?? '#6b7280' }}; color:#fff;">
                                    {{ $hw->stream->name }}
                                </span>
                            @endif
                            @if (!$hw->level && !$hw->stream)
                                <span class="badge bg-secondary">Tous niveaux</span>
                            @endif
                        </div>

                        <span class="badge bg-warning text-dark">Échéance {{ $hw->due_date->format('d/m/Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('professeur.submissions.index', $hw) }}" class="btn btn-sm btn-outline-primary">
                            {{ $hw->submissions_count }} rendu(s)
                        </a>
                        <div class="d-flex gap-1">
                            <a href="{{ route('professeur.homeworks.edit', $hw) }}"
                                class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('professeur.homeworks.destroy', $hw) }}" method="POST"
                                onsubmit="return confirm('Supprimer ce devoir ?')">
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
                    <i class="bi bi-journal-text" style="font-size:3rem; display:block; margin-bottom:1rem;"></i>
                    Aucun devoir créé.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $homeworks->appends(request()->query())->links() }}</div>
@endsection
