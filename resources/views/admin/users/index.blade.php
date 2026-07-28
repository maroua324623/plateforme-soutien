@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Administration</div>
        <h1 class="page-title">Gestion des utilisateurs</h1>
        <p class="page-subtitle">{{ $users->total() }} compte(s) au total</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-gradient">
        <i class="bi bi-plus-lg"></i> Nouvel utilisateur
    </a>
</div>

<div class="table-card mb-0">
    <form method="GET" class="d-flex flex-wrap gap-2 p-3 border-bottom">
        <div class="topbar-search flex-grow-1" style="max-width:100%;">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control-modern" style="padding-left:38px; border-radius:999px;"
                   placeholder="Rechercher par nom ou email...">
        </div>
        <select name="role" class="form-control-modern" style="max-width:180px;">
            <option value="">Tous les rôles</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="professeur" @selected(request('role') === 'professeur')>Professeur</option>
            <option value="etudiant" @selected(request('role') === 'etudiant')>Étudiant</option>
        </select>
        <button type="submit" class="btn-soft"><i class="bi bi-funnel"></i> Filtrer</button>
        @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users.index') }}" class="btn-soft text-danger"><i class="bi bi-x-lg"></i></a>
        @endif
    </form>

    <table class="table-modern">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Rôle</th>
                <th>Inscrit le</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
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
                    <td>
                        <span class="badge-role role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td class="text-muted">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-icon-sm edit" title="Modifier">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Supprimer {{ $user->name }} ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon-sm danger" title="Supprimer">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            Aucun utilisateur ne correspond à votre recherche.
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
        <div class="pagination-modern">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
