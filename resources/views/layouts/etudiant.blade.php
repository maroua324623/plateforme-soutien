<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Étudiant')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --brand-1: #059669;
            --brand-2: #047857;
            --bg-soft: #f6f7fb;
            --card-radius: 16px;
        }

        body {
            background: var(--bg-soft);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--brand-1), var(--brand-2));
            position: fixed;
            top: 0;
            left: 0;
            color: #fff;
            padding: 1.5rem 1rem;
        }

        .sidebar .brand {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, .85);
            border-radius: 10px;
            padding: .65rem 1rem;
            margin-bottom: .35rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, .15);
            color: #fff;
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }

        .stat-card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
            padding: 1.5rem;
            background: #fff;
        }

        /* ===== CARTES DEVOIRS ===== */
        .hw-card {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
            transition: transform .2s ease, box-shadow .2s ease;
            overflow: hidden;
            position: relative;
        }

        .hw-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
        }

        .hw-card .hw-top {
            height: 6px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
        }

        .hw-card.is-late .hw-top {
            background: linear-gradient(90deg, #dc2626, #f87171);
        }

        .hw-card.is-soon .hw-top {
            background: linear-gradient(90deg, #d97706, #fbbf24);
        }

        .hw-card.is-done .hw-top {
            background: linear-gradient(90deg, #059669, #34d399);
        }

        .hw-body {
            padding: 1.25rem;
        }

        .hw-title {
            font-weight: 700;
            font-size: 1.02rem;
            color: #1e1b2e;
            margin-bottom: .35rem;
        }

        .hw-desc {
            color: #6b7280;
            font-size: .85rem;
            line-height: 1.4;
            min-height: 38px;
        }

        .hw-meta {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
            margin: .75rem 0;
        }

        .hw-chip {
            font-size: .72rem;
            font-weight: 600;
            padding: .3rem .65rem;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
        }

        .chip-class {
            background: #eef2ff;
            color: #4f46e5;
        }

        .chip-due {
            background: #fef3c7;
            color: #92400e;
        }

        .chip-due.late {
            background: #fee2e2;
            color: #991b1b;
        }

        .chip-due.soon {
            background: #ffedd5;
            color: #9a3412;
        }

        .chip-done {
            background: #d1fae5;
            color: #065f46;
        }

        .hw-footer {
            border-top: 1px dashed #eee;
            padding-top: .85rem;
            margin-top: .5rem;
        }

        .btn-submit {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: .55rem 1rem;
            width: 100%;
            transition: opacity .15s;
        }

        .btn-submit:hover {
            opacity: .88;
            color: #fff;
        }

        .btn-view-grade {
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
        }

        .empty-state {
            text-align: center;
            padding: 3.5rem 1rem;
            color: #9ca3af;
        }

        .empty-state i {
            font-size: 2.8rem;
            opacity: .5;
            margin-bottom: .75rem;
            display: block;
        }

        .stat-card .icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
        }

        .card-pro {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
            transition: transform .15s ease;
        }

        .card-pro:hover {
            transform: translateY(-3px);
        }

        .btn-brand {
            background: linear-gradient(90deg, var(--brand-1), var(--brand-2));
            border: none;
            color: #fff;
        }

        .btn-brand:hover {
            opacity: .9;
            color: #fff;
        }

        .topbar {
            background: #fff;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .05);
            padding: 1rem 1.5rem;
        }

        /* ===== AVATAR ===== */
        .avatar-xs {
            width: 36px;
            height: 36px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand"><i class="bi bi-mortarboard-fill"></i> SoutienScolaire</div>
        <nav class="nav flex-column">
            <a href="{{ route('etudiant.dashboard') }}"
                class="nav-link {{ request()->routeIs('etudiant.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="{{ route('etudiant.videos.index') }}"
                class="nav-link {{ request()->routeIs('etudiant.videos.*') ? 'active' : '' }}">
                <i class="bi bi-camera-reels"></i> Mes cours
            </a>
            <a href="{{ route('etudiant.homeworks.index') }}"
                class="nav-link {{ request()->routeIs('etudiant.homeworks.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Devoirs
            </a>
            <!-- 👇 NOUVEAU LIEN PROFIL -->
            <a href="{{ route('profile.edit') }}"
                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Mon profil
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button class="nav-link border-0 bg-transparent w-100 text-start" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">@yield('title', 'Tableau de bord')</h4>
            <!-- 👇 AVATAR + NOM DANS LA TOPBAR -->
            <div class="d-flex align-items-center gap-2">
                @php
                    $avatarUrl = auth()->user()->avatar
                        ? asset('storage/' . auth()->user()->avatar)
                        : 'https://ui-avatars.com/api/?name=' .
                            urlencode(auth()->user()->name) .
                            '&background=059669&color=fff&size=100';
                @endphp
                <img src="{{ $avatarUrl }}" class="avatar-xs" alt="Avatar">
                <span class="text-muted">{{ auth()->user()->name }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

</body>

</html>
