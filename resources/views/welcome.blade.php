@extends('layouts.app')

@section('content')
    <x-landing-navbar />

    {{-- ============================================================= --}}
    {{-- 1. HERO — particules + typewriter + cartes flottantes + parallax --}}
    {{-- ============================================================= --}}
    <section class="hero-section" id="hero">
        <canvas id="heroParticles"></canvas>

        <div class="hero-inner">
            <div>
                <div class="hero-eyebrow"><i class="bi bi-stars"></i> {{ __('Plateforme éducative nouvelle génération') }}
                </div>
                <h1 class="hero-title">
                    {{ __('Apprends les mathématiques') }}<br>
                    {{ __('comme') }} <span class="hero-typewriter" id="heroTypewriter"></span>
                </h1>
                <p class="hero-desc">
                    {{ __("Vidéos de cours, devoirs corrigés et suivi de progression : tout ce qu'il te faut pour progresser à ton rythme, réuni en un seul endroit.") }}
                </p>
                <div class="hero-cta-row">
                    {{-- AJOUT : classe .ripple pour la micro-interaction d'onde au clic --}}
                    <a href="{{ route('register') }}" class="btn-gradient btn-gradient-glow ripple">
                        <i class="bi bi-rocket-takeoff-fill"></i> {{ __('Créer un compte étudiant') }}
                    </a>
                    <a href="{{ route('login') }}" class="btn-soft ripple ripple-dark"
                        style="background:rgba(255,255,255,.1); color:#fff; border-color:rgba(255,255,255,.18);">
                        <i class="bi bi-box-arrow-in-right"></i> {{ __('Se connecter') }}
                    </a>
                </div>
            </div>

            <div class="hero-visual" data-parallax>
                <div class="hero-visual-core"></div>

                {{-- AJOUT : glass-card pour un rendu verre plutôt qu'un fond plein --}}
                <div class="floating-card fc-1 glass-card hover-lift">
                    <div class="fc-icon"><i class="bi bi-play-circle-fill"></i></div>
                    <div>
                        <div class="fc-title">{{ __('Fonctions dérivées') }}</div>
                        <div class="fc-sub">{{ __('Terminale') }}</div>
                    </div>
                </div>

                <div class="floating-card fc-2 glass-card hover-lift">
                    <div class="fc-icon"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="fc-title">{{ __('Devoir corrigé') }}</div>
                        <div class="fc-sub">18/20</div>
                    </div>
                </div>

                <div class="floating-card fc-3 glass-card hover-lift">
                    <div class="fc-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <div class="fc-title">{{ __('Progression') }}</div>
                        <div class="fc-sub">+24% {{ __('ce mois') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-scroll-cue"><i class="bi bi-chevron-down"></i></div>
    </section>

    {{-- ============================================================= --}}
    {{-- 1bis. HÉROS VIDÉO — AJOUT : présentation en vidéo + modal glass --}}
    {{-- ============================================================= --}}
    <section class="landing-section" id="video-hero">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('Découvre en 90 secondes') }}</div>
            <h2 class="section-title">{{ __('Vois la plateforme en action') }}</h2>
        </div>

        <div class="reveal" style="max-width:920px;margin:0 auto;">
            <div class="video-hero-frame position-relative rounded-4 overflow-hidden shadow-lg"
                style="aspect-ratio:16/9;background:linear-gradient(135deg,var(--primary-700),var(--violet-600));">
                {{-- Miniature statique tant que la vidéo n'est pas lancée --}}
                <img src="https://images.unsplash.com/photo-1596496050827-8299e0220de1?w=1200&q=80"
                    alt="{{ __('Aperçu de la plateforme') }}" class="w-100 h-100" style="object-fit:cover;opacity:.55;">

                <button type="button" class="btn-play-glass ripple position-absolute top-50 start-50 translate-middle"
                    data-bs-toggle="modal" data-bs-target="#videoModal"
                    aria-label="{{ __('Lancer la vidéo de présentation') }}">
                    <i class="bi bi-play-fill"></i>
                </button>
            </div>
        </div>
    </section>

    {{-- Modal glass contenant l'iframe vidéo, chargée seulement à l'ouverture --}}
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content glass-card border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title">{{ __('Présentation de la plateforme') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="{{ __('Fermer') }}"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden" id="videoModalBody">
                        {{-- data-src : remplacée par app.js au moment de l'ouverture, pour ne pas charger la vidéo inutilement --}}
                        <iframe data-src="https://www.youtube.com/embed/dQw4w9WgXcQ" allow="autoplay; encrypted-media"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{-- 2. STATS — anneaux circulaires + compteurs animés --}}
    {{-- ============================================================= --}}
    <section class="landing-section">
        <div class="stats-grid">
            @php
                $statsData = [
                    [
                        'value' => 2400,
                        'suffix' => '+',
                        'label' => __('Étudiants actifs'),
                        'color' => 'var(--primary-600)',
                    ],
                    [
                        'value' => 85,
                        'suffix' => '+',
                        'label' => __('Professeurs qualifiés'),
                        'color' => 'var(--cyan-500)',
                    ],
                    ['value' => 320, 'suffix' => '+', 'label' => __('Vidéos de cours'), 'color' => 'var(--violet-600)'],
                    [
                        'value' => 96,
                        'suffix' => '%',
                        'label' => __('Taux de satisfaction'),
                        'color' => 'var(--success)',
                    ],
                ];
                $ringR = 52;
                $ringC = 2 * M_PI * $ringR;
            @endphp
            @foreach ($statsData as $i => $s)
                <div class="stat-ring-card reveal delay-{{ $i + 1 }} hover-lift">
                    <svg viewBox="0 0 130 130" width="120" height="120" class="mx-auto">
                        <circle cx="65" cy="65" r="{{ $ringR }}" class="donut-ring-bg"></circle>
                        <circle cx="65" cy="65" r="{{ $ringR }}" class="stat-ring-svg" fill="none"
                            stroke="{{ $s['color'] }}" stroke-width="10" stroke-linecap="round"
                            stroke-dasharray="{{ $ringC }}" stroke-dashoffset="{{ $ringC }}"
                            data-ring-offset="{{ $ringC }}"
                            data-ring-fraction="{{ $s['suffix'] === '%' ? $s['value'] / 100 : 0.82 }}"
                            transform="rotate(-90 65 65)"></circle>
                    </svg>
                    <div class="stat-ring-value">
                        <span data-counter="{{ $s['value'] }}">0</span>{{ $s['suffix'] }}
                    </div>
                    <div class="stat-ring-label">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 2bis. CHIFFRES CLÉS EN GRAPHIQUE — AJOUT : comparaison visuelle --}}
    {{-- ============================================================= --}}
    <section class="landing-section landing-section-alt">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('La preuve par les résultats') }}</div>
            <h2 class="section-title">{{ __('Une progression mesurable') }}</h2>
            <p class="section-desc">{{ __('Moyenne de classe constatée avant / après 3 mois sur la plateforme.') }}</p>
        </div>

        <div class="row justify-content-center reveal">
            <div class="col-lg-8">
                <div class="glass-card p-4" style="height:320px;">
                    <canvas id="resultsChart"></canvas>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 3. SERVICES — effet 3D au survol + icônes animées --}}
    {{-- ============================================================= --}}
    <section class="landing-section" id="services">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('Ce que tu obtiens') }}</div>
            <h2 class="section-title">{{ __('Tout pour réussir en maths') }}</h2>
            <p class="section-desc">{{ __("Une méthode complète pensée pour t'accompagner du collège au lycée.") }}</p>
        </div>

        <div class="services-grid">
            @php
                $services = [
                    [
                        'icon' => 'bi-play-circle-fill',
                        'title' => __('Vidéos de cours'),
                        'desc' => __('Des explications claires, à ton rythme, disponibles à tout moment.'),
                    ],
                    [
                        'icon' => 'bi-journal-check',
                        'title' => __('Devoirs corrigés'),
                        'desc' => __('Un retour personnalisé de ton professeur sur chaque devoir rendu.'),
                    ],
                    [
                        'icon' => 'bi-graph-up-arrow',
                        'title' => __('Suivi de progression'),
                        'desc' => __('Visualise tes progrès matière par matière, semaine après semaine.'),
                    ],
                    [
                        'icon' => 'bi-chat-left-text-fill',
                        'title' => __('Échanges directs'),
                        'desc' => __('Pose tes questions et échange avec ton professeur en un clic.'),
                    ],
                    [
                        'icon' => 'bi-shield-check',
                        'title' => __('Compte sécurisé'),
                        'desc' => __('Vérification par email et protection de tes données personnelles.'),
                    ],
                    [
                        'icon' => 'bi-phone-fill',
                        'title' => __('Accessible partout'),
                        'desc' => __('Ordinateur, tablette ou smartphone : apprends où que tu sois.'),
                    ],
                ];
            @endphp
            @foreach ($services as $i => $svc)
                <div class="service-card reveal delay-{{ ($i % 3) + 1 }}" data-tilt>
                    <div class="service-icon"><i class="bi {{ $svc['icon'] }}"></i></div>
                    <div class="service-title">{{ $svc['title'] }}</div>
                    <div class="service-desc">{{ $svc['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 4. TIMELINE — comment ça marche --}}
    {{-- ============================================================= --}}
    <section class="landing-section" id="how-it-works">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('Simple et rapide') }}</div>
            <h2 class="section-title">{{ __('Comment ça marche') }}</h2>
        </div>

        <div class="timeline">
            @php
                $steps = [
                    [
                        'title' => __('Crée ton compte'),
                        'desc' => __('Inscription en moins de 2 minutes, aucune carte bancaire requise.'),
                    ],
                    [
                        'title' => __('Confirme ton email'),
                        'desc' => __('Un lien de sécurité pour activer ton accès aux cours.'),
                    ],
                    [
                        'title' => __('Choisis tes matières'),
                        'desc' => __('Accède aux vidéos et devoirs correspondant à ton niveau.'),
                    ],
                    [
                        'title' => __('Progresse chaque semaine'),
                        'desc' => __('Suis ta progression et reçois des retours personnalisés.'),
                    ],
                ];
            @endphp
            @foreach ($steps as $i => $step)
                <div class="timeline-step reveal" data-timeline-step>
                    <div class="timeline-num">{{ $i + 1 }}</div>
                    <div>
                        <div class="timeline-step-title">{{ $step['title'] }}</div>
                        <div class="timeline-step-desc">{{ $step['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 5. TÉMOIGNAGES — carrousel 3D --}}
    {{-- ============================================================= --}}
    <section class="landing-section landing-section-alt" id="testimonials">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('Ils nous font confiance') }}</div>
            <h2 class="section-title">{{ __('Témoignages') }}</h2>
        </div>

        @php
            $testimonials = [
                [
                    'name' => 'Yasmine B.',
                    'role' => __('Élève de Terminale'),
                    'quote' => __(
                        "Grâce aux vidéos, j'ai enfin compris les dérivées. Les corrections de devoirs sont super détaillées.",
                    ),
                ],
                [
                    'name' => 'Karim T.',
                    'role' => __('Élève de Première'),
                    'quote' => __(
                        'Le suivi de progression me motive à continuer chaque semaine. Une vraie différence sur mes notes.',
                    ),
                ],
                [
                    'name' => 'Sofia L.',
                    'role' => __('Parent d\'élève'),
                    'quote' => __(
                        'Une plateforme sérieuse et rassurante, avec un vrai suivi personnalisé pour mon fils.',
                    ),
                ],
            ];
        @endphp

        <div class="testimonials-viewport" id="testimonialsViewport">
            @foreach ($testimonials as $i => $t)
                <div class="testimonial-card glass-card" data-index="{{ $i }}">
                    <p class="testimonial-quote">"{{ $t['quote'] }}"</p>
                    <div class="testimonial-author">
                        <div class="avatar-chip">{{ strtoupper(substr($t['name'], 0, 1)) }}</div>
                        <div>
                            <div class="testimonial-author-name">{{ $t['name'] }}</div>
                            <div class="testimonial-author-role">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="testimonial-nav">
            <button class="testimonial-nav-btn ripple ripple-dark" id="testimonialPrev" type="button"
                aria-label="Précédent"><i class="bi bi-chevron-left"></i></button>
            <button class="testimonial-nav-btn ripple ripple-dark" id="testimonialNext" type="button"
                aria-label="Suivant"><i class="bi bi-chevron-right"></i></button>
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 6. FAQ — accordéon --}}
    {{-- ============================================================= --}}
    <section class="landing-section" id="faq">
        <div class="section-head reveal">
            <div class="section-eyebrow">{{ __('Questions fréquentes') }}</div>
            <h2 class="section-title">FAQ</h2>
        </div>

        <div class="faq-list">
            @php
                $faqs = [
                    [
                        __('La plateforme est-elle gratuite ?'),
                        __(
                            'La création de compte est gratuite. Certaines matières avancées peuvent nécessiter un abonnement — détails disponibles après inscription.',
                        ),
                    ],
                    [
                        __('Comment mon professeur corrige-t-il mes devoirs ?'),
                        __(
                            'Tu déposes ton devoir en ligne, ton professeur le corrige et te laisse un retour écrit détaillé accessible depuis ton tableau de bord.',
                        ),
                    ],
                    [
                        __('Puis-je changer de matière en cours d\'année ?'),
                        __('Oui, tu peux accéder à toutes les matières disponibles pour ton niveau à tout moment.'),
                    ],
                    [
                        __('Mes données sont-elles protégées ?'),
                        __(
                            "Oui, ton adresse email est vérifiée à l'inscription et tes données ne sont jamais partagées avec des tiers.",
                        ),
                    ],
                ];
            @endphp
            @foreach ($faqs as $i => $faq)
                <div class="faq-item reveal delay-{{ ($i % 4) + 1 }}">
                    <div class="faq-question" data-faq-toggle>
                        <span>{{ $faq[0] }}</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">{{ $faq[1] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 7. NEWSLETTER — glassmorphism --}}
    {{-- ============================================================= --}}
    <section class="newsletter-section">
        <div class="newsletter-card glass-card reveal">
            <h2>{{ __('Reste informé(e)') }}</h2>
            <p>{{ __('Reçois nos conseils de méthode et les nouveautés de la plateforme.') }}</p>
            <form class="newsletter-form" id="newsletterForm">
                <div class="field-float mb-0 flex-grow-1">
                    <input type="email" id="newsletterEmail" placeholder=" " required>
                    <label for="newsletterEmail">{{ __('Ton adresse email') }}</label>
                </div>
                <button type="submit" class="btn-gradient ripple" id="newsletterSubmitBtn">
                    <i class="bi bi-send-fill"></i> {{ __("S'inscrire") }}
                </button>
            </form>
        </div>
    </section>

    {{-- ============================================================= --}}
    {{-- 8. CTA — dégradé animé --}}
    {{-- ============================================================= --}}
    <section class="cta-section gradient-animated">
        <div class="reveal">
            <h2>{{ __('Prêt(e) à progresser en mathématiques ?') }}</h2>
            <p>{{ __('Rejoins des milliers d\'étudiants qui progressent chaque semaine.') }}</p>
            <a href="{{ route('register') }}" class="cta-btn-light ripple ripple-dark">
                <i class="bi bi-rocket-takeoff-fill"></i> {{ __('Créer un compte étudiant') }}
            </a>
        </div>
    </section>

    <x-guest-footer />

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script>
            (function() {
                /* ---------------------------------------------------------
                   1) NAVBAR — burger (le scroll/glass est géré par app.js)
                --------------------------------------------------------- */
                const burger = document.getElementById('landingBurger');
                const navLinks = document.getElementById('landingNavLinks');
                if (burger) {
                    burger.addEventListener('click', function() {
                        burger.classList.toggle('open');
                        navLinks.classList.toggle('open');
                    });
                }

                /* ---------------------------------------------------------
                   2) DARK MODE — bascule + mémorisation (localStorage)
                --------------------------------------------------------- */
                const themeToggle = document.getElementById('themeToggle');
                const savedTheme = localStorage.getItem('ss-theme');
                if (savedTheme === 'dark') document.body.classList.add('dark-mode');

                if (themeToggle) {
                    themeToggle.addEventListener('click', function() {
                        document.body.classList.toggle('dark-mode');
                        const isDark = document.body.classList.contains('dark-mode');
                        localStorage.setItem('ss-theme', isDark ? 'dark' : 'light');
                        themeToggle.querySelector('i').className = isDark ? 'bi bi-sun-fill' :
                            'bi bi-moon-stars-fill';
                    });
                }

                /* ---------------------------------------------------------
                   3) TYPEWRITER — effet machine à écrire, sans librairie
                --------------------------------------------------------- */
                const words = [
                    @foreach ([__('un jeu'), __('une aventure'), __('un défi motivant')] as $w)
                        "{{ $w }}",
                    @endforeach
                ];
                const twEl = document.getElementById('heroTypewriter');
                let wordIndex = 0,
                    charIndex = 0,
                    deleting = false;

                function typeLoop() {
                    const current = words[wordIndex];
                    if (!deleting) {
                        charIndex++;
                        twEl.textContent = current.slice(0, charIndex);
                        if (charIndex === current.length) {
                            deleting = true;
                            setTimeout(typeLoop, 1400);
                            return;
                        }
                    } else {
                        charIndex--;
                        twEl.textContent = current.slice(0, charIndex);
                        if (charIndex === 0) {
                            deleting = false;
                            wordIndex = (wordIndex + 1) % words.length;
                        }
                    }
                    setTimeout(typeLoop, deleting ? 40 : 80);
                }
                if (twEl) typeLoop();

                /* ---------------------------------------------------------
                   4) PARTICULES — AJOUT : réutilise window.ParticleField (app.js)
                      au lieu du code dupliqué précédemment.
                --------------------------------------------------------- */
                const heroCanvas = document.getElementById('heroParticles');
                if (heroCanvas && window.ParticleField) {
                    new window.ParticleField(heroCanvas, {
                        density: 20,
                        maxCount: 60
                    });
                }

                /* ---------------------------------------------------------
                   5) PARALLAX léger sur le visuel du hero (suit la souris)
                --------------------------------------------------------- */
                const parallaxEl = document.querySelector('[data-parallax]');
                if (parallaxEl) {
                    document.querySelector('.hero-section').addEventListener('mousemove', function(e) {
                        const x = (e.clientX / window.innerWidth - .5) * 16;
                        const y = (e.clientY / window.innerHeight - .5) * 16;
                        parallaxEl.style.transform = 'translate(' + x + 'px,' + y + 'px)';
                    });
                }

                /* ---------------------------------------------------------
                   6) SCROLL REVEAL — IntersectionObserver, sans librairie
                --------------------------------------------------------- */
                const revealEls = document.querySelectorAll('.reveal, [data-timeline-step]');
                const observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) entry.target.classList.add('in-view');
                    });
                }, {
                    threshold: .15
                });
                revealEls.forEach(function(el) {
                    observer.observe(el);
                });

                /* ---------------------------------------------------------
                   7) COMPTEURS + ANNEAUX — déclenchés à l'apparition
                --------------------------------------------------------- */
                const counters = document.querySelectorAll('[data-counter]');
                const counterObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (!entry.isIntersecting || entry.target.dataset.done) return;
                        entry.target.dataset.done = '1';
                        const target = parseInt(entry.target.getAttribute('data-counter'), 10) || 0;
                        const duration = 1200,
                            start = performance.now();

                        function tick(now) {
                            const p = Math.min((now - start) / duration, 1);
                            entry.target.textContent = Math.round((1 - Math.pow(1 - p, 3)) * target);
                            if (p < 1) requestAnimationFrame(tick);
                        }
                        requestAnimationFrame(tick);
                    });
                }, {
                    threshold: .4
                });
                counters.forEach(function(el) {
                    counterObserver.observe(el);
                });

                const rings = document.querySelectorAll('.stat-ring-svg');
                const ringObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (!entry.isIntersecting || entry.target.dataset.done) return;
                        entry.target.dataset.done = '1';
                        const circumference = parseFloat(entry.target.dataset.ringOffset);
                        const fraction = parseFloat(entry.target.dataset.ringFraction);
                        requestAnimationFrame(function() {
                            entry.target.style.strokeDashoffset = circumference * (1 - fraction);
                        });
                    });
                }, {
                    threshold: .4
                });
                rings.forEach(function(el) {
                    ringObserver.observe(el);
                });

                /* ---------------------------------------------------------
                   8) SERVICES — tilt 3D léger au survol (souris)
                --------------------------------------------------------- */
                document.querySelectorAll('[data-tilt]').forEach(function(card) {
                    card.addEventListener('mousemove', function(e) {
                        const rect = card.getBoundingClientRect();
                        const x = (e.clientX - rect.left) / rect.width - .5;
                        const y = (e.clientY - rect.top) / rect.height - .5;
                        card.style.transform = 'perspective(600px) rotateX(' + (-y * 8) + 'deg) rotateY(' +
                            (x * 8) + 'deg) translateY(-4px)';
                    });
                    card.addEventListener('mouseleave', function() {
                        card.style.transform = 'perspective(600px) rotateX(0) rotateY(0) translateY(0)';
                    });
                });

                /* ---------------------------------------------------------
                   9) TÉMOIGNAGES — carrousel 3D fait main
                --------------------------------------------------------- */
                const cards = Array.from(document.querySelectorAll('.testimonial-card'));
                let activeIndex = 0;

                function renderCarousel() {
                    cards.forEach(function(card, i) {
                        const offset = i - activeIndex;
                        if (offset === 0) {
                            card.style.transform = 'translateX(0) scale(1) rotateY(0)';
                            card.style.opacity = '1';
                            card.style.zIndex = 3;
                        } else if (Math.abs(offset) === 1 || (cards.length === 3 && Math.abs(offset) === 2)) {
                            const dir = offset > 0 ? 1 : -1;
                            card.style.transform = 'translateX(' + (dir * 60) + '%) scale(.82) rotateY(' + (-dir *
                                25) + 'deg)';
                            card.style.opacity = '.45';
                            card.style.zIndex = 2;
                        } else {
                            card.style.transform = 'translateX(0) scale(.6)';
                            card.style.opacity = '0';
                            card.style.zIndex = 1;
                        }
                    });
                }
                renderCarousel();

                document.getElementById('testimonialPrev')?.addEventListener('click', function() {
                    activeIndex = (activeIndex - 1 + cards.length) % cards.length;
                    renderCarousel();
                });
                document.getElementById('testimonialNext')?.addEventListener('click', function() {
                    activeIndex = (activeIndex + 1) % cards.length;
                    renderCarousel();
                });
                setInterval(function() {
                    activeIndex = (activeIndex + 1) % cards.length;
                    renderCarousel();
                }, 6000);

                /* ---------------------------------------------------------
                   10) FAQ — accordéon (hauteur animée en CSS)
                --------------------------------------------------------- */
                document.querySelectorAll('[data-faq-toggle]').forEach(function(question) {
                    question.addEventListener('click', function() {
                        const item = question.closest('.faq-item');
                        const answer = item.querySelector('.faq-answer');
                        const isOpen = item.classList.contains('open');

                        document.querySelectorAll('.faq-item.open').forEach(function(openItem) {
                            openItem.classList.remove('open');
                            openItem.querySelector('.faq-answer').style.maxHeight = null;
                        });

                        if (!isOpen) {
                            item.classList.add('open');
                            answer.style.maxHeight = answer.scrollHeight + 'px';
                        }
                    });
                });

                /* ---------------------------------------------------------
                   11) NEWSLETTER — AJOUT : bouton "loading" + toast de succès
                       (remplace l'ancien bloc statique #newsletterThanks)
                --------------------------------------------------------- */
                const newsletterForm = document.getElementById('newsletterForm');
                if (newsletterForm) {
                    newsletterForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const btn = document.getElementById('newsletterSubmitBtn');
                        window.setButtonLoading(btn, true);

                        // Simulation d'un appel réseau — remplacer par un vrai fetch()/axios vers le contrôleur newsletter.
                        setTimeout(function() {
                            window.setButtonLoading(btn, false);
                            window.toast.success(
                                '{{ __('Merci ! Tu es bien inscrit(e) à la newsletter.') }}');
                            newsletterForm.reset();
                        }, 900);
                    });
                }

                /* ---------------------------------------------------------
                   12) VIDÉO — charge l'iframe uniquement à l'ouverture du modal
                       et coupe le son / la source à la fermeture.
                --------------------------------------------------------- */
                const videoModal = document.getElementById('videoModal');
                if (videoModal) {
                    const iframe = videoModal.querySelector('iframe');
                    const originalSrc = iframe.getAttribute('data-src');

                    videoModal.addEventListener('shown.bs.modal', function() {
                        iframe.src = originalSrc + '?autoplay=1';
                    });
                    videoModal.addEventListener('hidden.bs.modal', function() {
                        iframe.removeAttribute('src');
                    });
                }

                /* ---------------------------------------------------------
                   13) GRAPHIQUE — chiffres clés (avant / après 3 mois)
                --------------------------------------------------------- */
                const resultsCtx = document.getElementById('resultsChart');
                if (resultsCtx && window.Chart) {
                    new Chart(resultsCtx, {
                        type: 'bar',
                        data: {
                            labels: ['{{ __('Algèbre') }}', '{{ __('Analyse') }}', '{{ __('Probabilités') }}',
                                '{{ __('Géométrie') }}'
                            ],
                            datasets: [{
                                    label: '{{ __('Avant') }}',
                                    data: [10.2, 11.1, 9.8, 10.6],
                                    backgroundColor: 'rgba(100,96,122,.35)',
                                    borderRadius: 8,
                                },
                                {
                                    label: '{{ __('Après 3 mois') }}',
                                    data: [13.8, 14.5, 13.1, 13.9],
                                    backgroundColor: '#4f46e5',
                                    borderRadius: 8,
                                },
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    min: 0,
                                    max: 20,
                                    grid: {
                                        color: 'rgba(0,0,0,.06)'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }
            })();
        </script>
    @endpush
@endsection
