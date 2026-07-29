@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Vue d'ensemble</div>
            <h1 class="page-title">Bonjour {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
            <p class="page-subtitle">Voici ce qui se passe sur votre plateforme aujourd'hui.</p>
        </div>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.users.create') }}" class="btn-gradient">
                <i class="bi bi-plus-lg"></i> Nouvel utilisateur
            </a>
        @endif
    </div>

    @if (auth()->user()->isAdmin())
        {{-- ================= DASHBOARD ADMIN ================= --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-indigo"><i class="bi bi-people-fill"></i></div>
                    <div class="stat-value">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="stat-label">Utilisateurs</div>
                    <span class="stat-trend up"><i class="bi bi-arrow-up-short"></i> total</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-violet"><i class="bi bi-mortarboard-fill"></i></div>
                    <div class="stat-value">{{ $stats['total_professeurs'] ?? 0 }}</div>
                    <div class="stat-label">Professeurs</div>
                    <span class="stat-trend flat">actifs</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-emerald"><i class="bi bi-person-video3"></i></div>
                    <div class="stat-value">{{ $stats['total_etudiants'] ?? 0 }}</div>
                    <div class="stat-label">Étudiants</div>
                    <span class="stat-trend flat">inscrits</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-amber"><i class="bi bi-journal-check"></i></div>
                    <div class="stat-value">{{ $stats['total_homeworks'] ?? 0 }}</div>
                    <div class="stat-label">Devoirs publiés</div>
                    <span class="stat-trend flat">ce mois</span>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h2 class="h6 mb-0">Derniers utilisateurs inscrits</h2>
                <a href="{{ route('admin.users.index') }}" class="btn-soft">Voir tout <i class="bi bi-arrow-right"></i></a>
            </div>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($recentUsers ?? []) as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar-chip">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="user-cell-name">{{ $user->name }}</div>
                                        <div class="user-cell-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-role role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state"><i class="bi bi-inbox"></i>Aucun utilisateur pour le
                                moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif(auth()->user()->isProfesseur())
        {{-- ================= DASHBOARD PROFESSEUR ================= --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-indigo"><i class="bi bi-collection-play-fill"></i></div>
                    <div class="stat-value">{{ $stats['my_videos'] ?? 0 }}</div>
                    <div class="stat-label">Vidéos publiées</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-amber"><i class="bi bi-journal-text"></i></div>
                    <div class="stat-value">{{ $stats['my_homeworks'] ?? 0 }}</div>
                    <div class="stat-label">Devoirs créés</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-emerald"><i class="bi bi-check2-square"></i></div>
                    <div class="stat-value">{{ $stats['to_grade'] ?? 0 }}</div>
                    <div class="stat-label">Copies à corriger</div>
                </div>
            </div>
        </div>
    @else
        {{-- ================= DASHBOARD ÉTUDIANT ================= --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-indigo"><i class="bi bi-play-circle-fill"></i></div>
                    <div class="stat-value">{{ $stats['available_videos'] ?? 0 }}</div>
                    <div class="stat-label">Vidéos disponibles</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-amber"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stat-value">{{ $stats['pending_homeworks'] ?? 0 }}</div>
                    <div class="stat-label">Devoirs à rendre</div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon-chip chip-emerald"><i class="bi bi-award-fill"></i></div>
                    <div class="stat-value">{{ $stats['graded_homeworks'] ?? 0 }}</div>
                    <div class="stat-label">Devoirs corrigés</div>
                </div>
            </div>
        </div>
    @endif
@endsection

