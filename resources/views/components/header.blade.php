{{-- resources/views/components/header.blade.php --}}
<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="sidebar-toggle-btn btn-icon-sm" id="sidebarToggle" type="button" aria-label="Ouvrir le menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-search d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Rechercher un utilisateur, une vidéo, un devoir...">
        </div>
    </div>

    <div class="topbar-actions">
        <button class="icon-btn" type="button" aria-label="Notifications">
            <i class="bi bi-bell-fill"></i>
            <span class="dot"></span>
        </button>

        <div class="dropdown">
            <div class="topbar-profile" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-chip">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="topbar-profile-text d-none d-md-block">
                    <div class="topbar-profile-name">{{ auth()->user()->name }}</div>
                    <div class="topbar-profile-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <i class="bi bi-chevron-down d-none d-md-inline text-muted" style="font-size:.7rem;"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm border-0" style="border-radius:12px;">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
