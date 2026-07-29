<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe - Soutien Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card-reset {
            background: #ffffff;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .back-link:hover {
            color: #4f46e5;
        }

        .icon-reset {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .icon-reset i {
            font-size: 2.2rem;
            color: #fff;
        }

        .card-reset h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .card-reset .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .form-label-modern {
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e293b;
            margin-bottom: 0.4rem;
            display: block;
        }

        .form-control-modern {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control-modern:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: #fff;
            outline: none;
        }

        .input-group-modern {
            position: relative;
        }

        .input-group-modern .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
        }

        .input-group-modern .form-control-modern {
            padding-left: 2.8rem;
        }

        .btn-gradient-block {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .btn-gradient-block:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.3);
            color: #fff;
        }

        .password-requirements {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 0.3rem;
        }

        .password-requirements i {
            margin-right: 0.3rem;
        }

        .alert-error-modern {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            color: #991b1b;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .alert-error-modern i {
            font-size: 1.2rem;
            color: #ef4444;
        }

        .footer-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .footer-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .card-reset {
                padding: 2rem 1.5rem;
            }

            .card-reset h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <div class="card-reset">
        <!-- Lien retour -->
        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <!-- Icône cadenas -->
        <div class="icon-reset">
            <i class="bi bi-key-fill"></i>
        </div>

        <!-- Titre -->
        <h1>Nouveau mot de passe</h1>
        <p class="subtitle">
            Choisis un nouveau mot de passe pour ton compte.
        </p>

        <!-- Message d'erreur -->
        @if ($errors->any())
            <div class="alert-error-modern">
                <i class="bi bi-exclamation-triangle-fill"></i>
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <!-- Formulaire -->
        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label-modern">Adresse email</label>
                <div class="input-group-modern">
                    <span class="input-icon"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control-modern"
                        value="{{ old('email', $request->email) }}" required autofocus>
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="mb-3">
                <label class="form-label-modern">Nouveau mot de passe</label>
                <div class="input-group-modern">
                    <span class="input-icon"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control-modern" required
                        autocomplete="new-password">
                </div>
                <div class="password-requirements">
                    <i class="bi bi-info-circle"></i>
                    Au moins 8 caractères, une majuscule, une minuscule et un chiffre
                </div>
            </div>

            <!-- Confirmation -->
            <div class="mb-4">
                <label class="form-label-modern">Confirmer le mot de passe</label>
                <div class="input-group-modern">
                    <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password_confirmation" class="form-control-modern" required
                        autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn-gradient-block">
                <i class="bi bi-check-lg me-2"></i> Réinitialiser le mot de passe
            </button>
        </form>

        <div class="footer-link">
            <a href="{{ route('login') }}">Retour à la connexion</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
