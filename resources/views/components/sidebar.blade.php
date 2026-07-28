{{-- resources/views/components/sidebar.blade.php --}}
<aside class="sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-mark">SS</div>
        <div class="sidebar-brand-text">
            SoutienScolaire
            <small>Espace {{ ucfirst(auth()->user()->role) }}</small>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Tableau de bord
            </a>
        </li>

        @if(auth()->user()->isAdmin())
            <div class="sidebar-section-label">Administration</div>
            <li>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Utilisateurs
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-collection-play-fill"></i> Vidéos
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-journal-text"></i> Devoirs
                </a>
            </li>
        @endif

        @if(auth()->user()->isProfesseur())
            <div class="sidebar-section-label">Mon espace</div>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-collection-play-fill"></i> Mes vidéos
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-journal-text"></i> Devoirs
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-check2-square"></i> Corrections
                </a>
            </li>
        @endif

        @if(auth()->user()->isEtudiant())
            <div class="sidebar-section-label">Mon espace</div>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-play-circle-fill"></i> Vidéos
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-journal-text"></i> Mes devoirs
                </a>
            </li>
            <li>
                <a href="#" class="sidebar-link">
                    <i class="bi bi-chat-left-text-fill"></i> Remarques
                </a>
            </li>
        @endif

        <div class="sidebar-section-label">Compte</div>
        <li>
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Mon profil
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar-chip">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</aside>
