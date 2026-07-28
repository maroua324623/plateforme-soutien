
@extends('layouts.professeur')
@section('title', 'Gestion des étudiants')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold">👨‍🎓 Gestion des étudiants</h5>
</div>

<!-- Filtres -->
<div class="card-pro p-3 mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Niveau</label>
            <select name="level_id" class="form-select">
                <option value="">-- Tous les niveaux --</option>
                @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>
                        {{ $level->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Filière</label>
            <select name="stream_id" class="form-select">
                <option value="">-- Toutes les filières --</option>
                @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-brand w-100">
                <i class="bi bi-funnel"></i> Filtrer
            </button>
        </div>
    </form>
</div>

<!-- Liste des étudiants -->
<div class="card-pro p-3">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Niveau</th>
                <th>Filière</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $student->avatar ? asset('storage/'.$student->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($student->name).'&background=4f46e5&color=fff&size=40' }}"
                             class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                        <span class="fw-semibold">{{ $student->name }}</span>
                    </div>
                </td>
                <td>{{ $student->email }}</td>
                <td>
                    <span class="badge bg-primary">{{ $student->level->name ?? '—' }}</span>
                </td>
                <td>
                    <span class="badge" style="background:{{ $student->stream->color ?? '#6b7280' }}; color:#fff;">
                        {{ $student->stream->name ?? 'Tronc commun' }}
                    </span>
                </td>
                <td>
                    <span class="badge bg-success">✅ Actif</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="bi bi-people d-block" style="font-size:2rem;"></i>
                    Aucun étudiant trouvé.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $students->links() }}
    </div>
</div>

<div class="mt-2">
    <small class="text-muted">Total : {{ $students->total() }} étudiant(s)</small>
</div>
@endsection
