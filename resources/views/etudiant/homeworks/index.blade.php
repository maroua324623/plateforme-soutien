@extends('layouts.etudiant')
@section('title', 'Mes devoirs')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0 fw-bold">Mes devoirs</h5>
            <small class="text-muted">{{ $homeworks->total() }} devoir(s) au total</small>
        </div>
    </div>

    <div class="row g-4">
        @forelse($homeworks as $hw)
            @php
                $isDone = in_array($hw->id, $submissions);
                $daysLeft = now()->diffInDays($hw->due_date, false);
                $isLate = !$isDone && $daysLeft < 0;
                $isSoon = !$isDone && $daysLeft >= 0 && $daysLeft <= 2;

                $cardClass = $isDone ? 'is-done' : ($isLate ? 'is-late' : ($isSoon ? 'is-soon' : ''));
                $chipClass = $isLate ? 'late' : ($isSoon ? 'soon' : '');
            @endphp

            <div class="col-md-4">
                <div class="hw-card {{ $cardClass }}">
                    <div class="hw-top"></div>
                    <div class="hw-body">
                        <div class="hw-title">{{ $hw->title }}</div>
                        <div class="hw-desc">{{ Str::limit($hw->description ?? 'Aucune description fournie.', 85) }}</div>

                        <div class="hw-meta">
                            <span class="hw-chip chip-class">
                                <i class="bi bi-people-fill"></i> {{ $hw->schoolClass->name ?? '—' }}
                            </span>

                            @if ($isDone)
                                <span class="hw-chip chip-done">
                                    <i class="bi bi-check-circle-fill"></i> Rendu
                                </span>
                            @else
                                <span class="hw-chip chip-due {{ $chipClass }}">
                                    <i class="bi bi-clock-fill"></i>
                                    @if ($isLate)
                                        En retard
                                    @elseif($daysLeft == 0)
                                        Dernier jour
                                    @else
                                        {{ $hw->due_date->format('d/m/Y') }}
                                    @endif
                                </span>
                            @endif
                        </div>

                        <div class="hw-footer">
                            @if ($isDone)
                                <a href="{{ route('etudiant.homeworks.show', $hw) }}"
                                    class="btn btn-outline-primary btn-view-grade">
                                    <i class="bi bi-eye"></i> Voir ma note
                                </a>
                            @else
                                <a href="{{ route('etudiant.homeworks.show', $hw) }}"
                                    class="btn-submit d-inline-block text-center text-decoration-none">
                                    <i class="bi bi-upload"></i> Rendre le devoir
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-journal-check"></i>
                    <p class="mb-0">Aucun devoir pour le moment.</p>
                    <small>Reviens plus tard, ton professeur en publiera bientôt !</small>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $homeworks->links() }}</div>
@endsection
