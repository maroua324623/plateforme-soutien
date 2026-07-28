{{-- resources/views/components/landing-navbar.blade.php --}}
<nav class="landing-navbar" id="landingNavbar">
    <a href="{{ route('welcome') }}" class="landing-navbar-brand text-decoration-none">
        <div class="public-navbar-brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="public-navbar-brand-name">SoutienScolaire</div>
    </a>

    <div class="landing-navbar-links" id="landingNavLinks">
        <a href="#hero">{{ __('Accueil') }}</a>
        <a href="#services">{{ __('Services') }}</a>
        <a href="#how-it-works">{{ __('Comment ça marche') }}</a>
        <a href="#testimonials">{{ __('Témoignages') }}</a>
        <a href="#faq">FAQ</a>

        <div class="lang-switch on-light">
            <a href="{{ route('locale.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
            <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">عربي</a>
        </div>

        <button class="theme-toggle-btn" id="themeToggle" type="button" aria-label="Basculer le thème">
            <i class="bi bi-moon-stars-fill"></i>
        </button>

        @auth
            <a href="{{ route('dashboard') }}" class="btn-gradient">
                <i class="bi bi-speedometer2"></i> {{ __('Tableau de bord') }}
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-gradient">
                <i class="bi bi-box-arrow-in-right"></i> {{ __('Se connecter') }}
            </a>
        @endauth
    </div>

    <button class="navbar-burger" id="landingBurger" type="button" aria-label="Menu">
        <span></span>
    </button>
</nav>
