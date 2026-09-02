@php
    $locale = app()->getLocale();
    $isAr = $locale === 'ar';
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isAr ? 'إنشاء حساب' : 'Créer un compte' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="auth-body {{ $isAr ? 'is-rtl' : '' }}">

    <div class="auth-page">

        <div class="auth-hero" style="background-image: url('{{ asset('images/auth-hero.jpg') }}');">
            <div class="auth-hero-overlay"></div>
            <div class="auth-hero-content">
                <h2>{{ $isAr ? 'انضم إلى آلاف الطلاب' : 'Rejoins des milliers d\'étudiants' }}</h2>
                <p>{{ $isAr ? 'دروس، تمارين وتصحيحات مع أفضل الأساتذة' : 'Cours, exercices et corrections avec les meilleurs professeurs' }}
                </p>
            </div>
        </div>

        <div class="auth-form-side">
            <div class="auth-card">

                <div class="auth-brand">
                    <div class="auth-brand-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10L12 5 2 10l10 5 10-5z" />
                            <path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5" />
                        </svg>
                    </div>
                    <div class="auth-brand-text">
                        <strong>{{ config('app.name', 'Plateforme') }}</strong>
                        <span>{{ $isAr ? 'تعلّم بذكاء، انجح بثقة' : 'Apprends avec intelligence, réussis avec confiance' }}</span>
                    </div>
                </div>

                <h1 class="auth-title">{{ $isAr ? 'إنشاء حساب' : 'Créer un compte' }}</h1>
                <p class="auth-subtitle">
                    {{ $isAr ? 'انضم إلى المنصة كطالب' : "Rejoins la plateforme en tant qu'étudiant" }}
                </p>

                @if ($errors->any())
                    <div class="auth-alert auth-alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="auth-form" id="registerForm">
                    @csrf

                    {{-- Nom complet --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                            </svg>
                        </span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="input-field" placeholder="{{ $isAr ? 'مثال: سارة بن علي' : 'Ex : Sarah Benali' }}"
                            required autofocus autocomplete="name">
                    </div>

                    {{-- Email --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 6l-10 7L2 6" />
                                <path d="M2 6h20v12H2z" />
                            </svg>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="input-field" placeholder="{{ $isAr ? 'البريد الإلكتروني' : 'Adresse email' }}"
                            required autocomplete="username">
                    </div>

                    {{-- ===== NIVEAU (Maroua) ===== --}}
                    <div class="input-group" style="margin-bottom: 1rem;">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5z" />
                                <path d="M2 17l10 5 10-5" />
                                <path d="M2 12l10 5 10-5" />
                            </svg>
                        </span>
                        <select name="level_id" id="levelSelect" class="input-field" required>
                            <option value="">-- {{ $isAr ? 'اختر مستواك' : 'Sélectionner ton niveau' }} --
                            </option>
                            @foreach ($levels as $level)
                                <option value="{{ $level->id }}"
                                    data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                                    {{ old('level_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ===== FILIÈRE (Maroua) ===== --}}
                    <div class="input-group" id="streamWrapper" style="display:none; margin-bottom: 1rem;">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                            </svg>
                        </span>
                        <select name="stream_id" id="streamSelect" class="input-field">
                            <option value="">-- {{ $isAr ? 'اختر تخصصك' : 'Sélectionner ta filière' }} --
                            </option>
                        </select>
                    </div>

                    <div id="noStreamInfo"
                        style="display:none; margin-bottom: 1rem; padding: 0.75rem; background: #eef2ff; border-radius: 10px; color: #4f46e5; font-size: 0.9rem;">
                        <i class="bi bi-info-circle"></i>
                        {{ $isAr ? 'هذا المستوى مشترك، لا تخصص محدد' : 'Ce niveau est un tronc commun, aucune filière n\'est requise.' }}
                    </div>

                    {{-- Mot de passe --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="11" width="14" height="10" rx="2" />
                                <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                            </svg>
                        </span>
                        <input type="password" name="password" id="password" class="input-field"
                            placeholder="{{ $isAr ? 'كلمة المرور' : 'Mot de passe' }}" required
                            autocomplete="new-password" oninput="updatePasswordStrength(this.value)">
                        <button type="button" class="input-toggle" onclick="togglePassword('password', this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>

                    {{-- Indicateur de force --}}
                    <div class="password-strength" id="passwordStrength">
                        <div class="password-strength-bars">
                            <span></span><span></span><span></span><span></span>
                        </div>
                        <small id="passwordStrengthLabel"></small>
                    </div>

                    {{-- Confirmation --}}
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="11" width="14" height="10" rx="2" />
                                <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                            </svg>
                        </span>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="input-field"
                            placeholder="{{ $isAr ? 'تأكيد كلمة المرور' : 'Confirmer le mot de passe' }}" required
                            autocomplete="new-password">
                        <button type="button" class="input-toggle"
                            onclick="togglePassword('password_confirmation', this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>

                    <button type="submit" class="auth-btn-primary">
                        {{ $isAr ? 'إنشاء حسابي' : 'Créer mon compte' }}
                    </button>

                    <p class="auth-note">
                        {{ $isAr
                            ? 'سيتعين عليك تفعيل حسابك عبر البريد الإلكتروني.'
                            : 'Ton compte devra être vérifié par email avant utilisation.' }}
                    </p>

                    <div class="auth-divider">
                        <span>{{ $isAr ? 'أو' : 'OU' }}</span>
                    </div>

                    <p class="auth-switch">
                        {{ $isAr ? 'لديك حساب بالفعل؟' : 'Déjà un compte ?' }}
                        <a href="{{ route('login') }}">{{ $isAr ? 'تسجيل الدخول' : 'Se connecter' }}</a>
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

        function updatePasswordStrength(value) {
            const bars = document.querySelectorAll('#passwordStrength .password-strength-bars span');
            const label = document.getElementById('passwordStrengthLabel');

            let score = 0;
            if (value.length >= 8) score++;
            if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
            if (/\d/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            const levels = [{
                    color: '#e2e8f0',
                    text: ''
                },
                {
                    color: '#dc2626',
                    text: '{{ $isAr ? 'ضعيفة' : 'Faible' }}'
                },
                {
                    color: '#f59e0b',
                    text: '{{ $isAr ? 'متوسطة' : 'Moyen' }}'
                },
                {
                    color: '#22c55e',
                    text: '{{ $isAr ? 'جيدة' : 'Bon' }}'
                },
                {
                    color: '#16a34a',
                    text: '{{ $isAr ? 'ممتازة' : 'Excellent' }}'
                },
            ];

            const current = value.length === 0 ? levels[0] : levels[score];

            bars.forEach((bar, i) => {
                bar.style.background = i < score ? current.color : '#e2e8f0';
            });
            label.textContent = current.text;
            label.style.color = current.color;
        }

        // ===== Gestion dynamique des filières (Maroua) =====
        document.addEventListener('DOMContentLoaded', function() {
            const levelSelect = document.getElementById('levelSelect');
            const streamWrapper = document.getElementById('streamWrapper');
            const streamSelect = document.getElementById('streamSelect');
            const noStreamInfo = document.getElementById('noStreamInfo');

            levelSelect.addEventListener('change', function() {
                const levelId = this.value;
                const hasStreams = this.options[this.selectedIndex]?.dataset.hasStreams === '1';

                streamSelect.innerHTML =
                    '<option value="">-- {{ $isAr ? 'اختر تخصصك' : 'Sélectionner ta filière' }} --</option>';

                if (!levelId) {
                    streamWrapper.style.display = 'none';
                    noStreamInfo.style.display = 'none';
                    return;
                }

                if (!hasStreams) {
                    streamWrapper.style.display = 'none';
                    noStreamInfo.style.display = 'block';
                    return;
                }

                noStreamInfo.style.display = 'none';
                streamWrapper.style.display = 'block';

                fetch(`/api/levels/${levelId}/streams`)
                    .then(res => res.json())
                    .then(data => {
                        data.streams.forEach(stream => {
                            const opt = document.createElement('option');
                            opt.value = stream.id;
                            opt.textContent = stream.name;
                            streamSelect.appendChild(opt);
                        });
                    })
                    .catch(err => console.error('Erreur:', err));
            });

            if (levelSelect.value) {
                levelSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>

</html>
