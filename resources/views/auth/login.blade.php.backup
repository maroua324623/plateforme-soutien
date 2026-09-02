@php
    $locale = app()->getLocale(); // 'ar' ou 'fr'
    $isAr = $locale === 'ar';
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isAr ? 'تسجيل الدخول' : 'Connexion' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body {{ $isAr ? 'is-rtl' : '' }}">

    <div class="auth-page">

        {{-- Colonne image (plein hauteur) --}}
        <div class="auth-hero" style="background-image: url('{{ asset('images/auth-hero.jpg') }}');">
            <div class="auth-hero-overlay"></div>
            <div class="auth-hero-content">
                <h2>{{ $isAr ? 'منصتك التعليمية للرياضيات' : 'Ta plateforme de mathématiques' }}</h2>
                <p>{{ $isAr ? 'تعلّم، تدرّب، وتفوّق مع أفضل الأساتذة' : 'Apprends, entraîne-toi et progresse avec les meilleurs professeurs' }}</p>
            </div>
        </div>

        {{-- Colonne formulaire --}}
        <div class="auth-form-side">
            <div class="auth-card">

                {{-- Marque : badge + nom + slogan (remplace le logo tant qu'il n'est pas fourni) --}}
                <div class="auth-brand">
                    <div class="auth-brand-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10L12 5 2 10l10 5 10-5z"/>
                            <path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>
                        </svg>
                    </div>
                    <div class="auth-brand-text">
                        <strong>{{ config('app.name', 'Plateforme') }}</strong>
                        <span>{{ $isAr ? 'تعلّم بذكاء، انجح بثقة' : 'Apprends avec intelligence, réussis avec confiance' }}</span>
                    </div>
                </div>

                <h1 class="auth-title">{{ $isAr ? 'مرحباً بعودتك' : 'Bienvenue' }}</h1>
                <p class="auth-subtitle">
                    {{ $isAr ? 'سجّل الدخول للمتابعة إلى حسابك' : 'Connecte-toi pour accéder à ton espace' }}
                </p>

                {{-- Erreurs de validation --}}
                @if ($errors->any())
                    <div class="auth-alert auth-alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Message de statut (ex: lien de réinitialisation envoyé) --}}
                @if (session('status'))
                    <div class="auth-alert auth-alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

                    {{-- Email --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16v16H4z" opacity="0"/>
                                <path d="M22 6l-10 7L2 6"/>
                                <path d="M2 6h20v12H2z"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="input-field"
                            placeholder="{{ $isAr ? 'البريد الإلكتروني' : 'Adresse email' }}"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>

                    {{-- Mot de passe --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="11" width="14" height="10" rx="2"/>
                                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="input-field"
                            placeholder="{{ $isAr ? 'كلمة المرور' : 'Mot de passe' }}"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="input-toggle" onclick="togglePassword('password', this)" aria-label="Afficher le mot de passe">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Se souvenir + mot de passe oublié --}}
                    <div class="auth-form-row">
                        <label class="auth-checkbox">
                            <input type="checkbox" name="remember">
                            <span>{{ $isAr ? 'تذكرني' : 'Se souvenir de moi' }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="auth-link-muted">
                                {{ $isAr ? 'نسيت كلمة المرور؟' : 'Mot de passe oublié ?' }}
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="auth-btn-primary">
                        {{ $isAr ? 'تسجيل الدخول' : 'Se connecter' }}
                    </button>

                    <div class="auth-divider">
                        <span>{{ $isAr ? 'أو' : 'OU' }}</span>
                    </div>

                    <p class="auth-switch">
                        {{ $isAr ? 'ليس لديك حساب؟' : "Pas encore de compte ?" }}
                        <a href="{{ route('register') }}">{{ $isAr ? 'أنشئ حساباً' : 'Créer un compte' }}</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId, btn) {
            const field = document.getElementById(fieldId);
            field.type = field.type === 'password' ? 'text' : 'password';
            btn.classList.toggle('is-visible');
        }
    </script>
</body>
</html>
