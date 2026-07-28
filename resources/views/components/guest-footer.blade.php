{{-- resources/views/components/guest-footer.blade.php --}}
<footer class="public-footer">
    <div class="public-footer-grid">
        <div>
            <div class="public-footer-brand">
                <div class="public-navbar-brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="public-footer-brand-name">SoutienScolaire</div>
            </div>
            <p class="public-footer-desc">
                {{ __("Une plateforme de soutien scolaire pensée pour t'accompagner : vidéos de cours, devoirs corrigés et suivi de progression, réunis en un seul endroit.") }}
            </p>
            <div class="footer-social-row">
                <a href="#" class="footer-social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="footer-social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="footer-social-icon" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                <a href="#" class="footer-social-icon" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>

        <div>
            <div class="public-footer-title">{{ __('Liens utiles') }}</div>
            <div class="public-footer-links">
                <a href="{{ route('welcome') }}">{{ __('Accueil') }}</a>
                <a href="{{ route('register') }}">{{ __('Créer un compte') }}</a>
                <a href="{{ route('login') }}">{{ __('Se connecter') }}</a>
            </div>
        </div>

        <div>
            <div class="public-footer-title">{{ __('Assistance') }}</div>
            <div class="public-footer-links">
                <a href="mailto:contact@soutienscolaire.test">contact@soutienscolaire.test</a>
                <a href="{{ route('password.request') }}">{{ __('Mot de passe oublié ?') }}</a>
            </div>
        </div>
    </div>

    <div class="public-footer-bottom">
        <span>&copy; {{ now()->year }} SoutienScolaire. {{ __('Tous droits réservés.') }}</span>
        <span>{{ __("Apprends avec intelligence, réussis avec confiance") }}</span>
    </div>
</footer>
