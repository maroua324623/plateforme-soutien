@extends('layouts.app')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-hero-panel">
            <div class="auth-quote-box">
                <div class="auth-quote-mark">"</div>
                <p>Un dernier petit pas avant de commencer : confirme ton adresse email.</p>
                <div class="auth-quote-footer">
                    <i class="bi bi-shield-check"></i> Ton compte, ta sécurité.
                </div>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="auth-form-inner text-center">
                <div class="auth-status-icon">
                    <i class="bi bi-envelope-paper-fill"></i>
                </div>

                <div class="auth-card-heading">
                    <h1 class="font-display">Confirme ton adresse email</h1>
                    <p>
                        Pour accéder à tes vidéos de cours et à tes devoirs, tu dois d'abord confirmer
                        ton adresse email. Nous venons de t'envoyer un lien de confirmation.
                    </p>
                </div>

                <div class="auth-step-list">
                    <div class="auth-step-item done">
                        <span class="auth-step-icon"><i class="bi bi-check-lg"></i></span>
                        Compte créé avec succès
                    </div>
                    <div class="auth-step-item pending">
                        <span class="auth-step-icon"><i class="bi bi-hourglass-split"></i></span>
                        En attente de la confirmation par email
                    </div>
                    <div class="auth-step-item locked">
                        <span class="auth-step-icon"><i class="bi bi-lock-fill"></i></span>
                        Accès à tes cours et devoirs
                    </div>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert-modern success text-start">
                        <i class="bi bi-check-circle-fill"></i>
                        Un nouveau lien de vérification vient d'être envoyé à l'adresse que tu as fournie lors de l'inscription.
                    </div>
                @endif

                <div class="d-flex flex-column gap-2 mt-3">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn-gradient btn-gradient-block">
                            <i class="bi bi-arrow-repeat"></i> Renvoyer l'email de confirmation
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-soft btn-soft-block">
                            <i class="bi bi-box-arrow-right"></i> Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
