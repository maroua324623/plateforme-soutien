<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification email - Soutien Scolaire</title>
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

        .card-verify {
            background: #ffffff;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .icon-email {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .icon-email i {
            font-size: 2.5rem;
            color: #fff;
        }

        .card-verify h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .card-verify .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .card-verify .email-highlight {
            color: #4f46e5;
            font-weight: 600;
        }

        .steps {
            text-align: left;
            margin: 1.5rem 0;
            padding: 0;
            list-style: none;
        }

        .steps li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0;
            color: #475569;
            font-size: 0.95rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .steps li:last-child {
            border-bottom: none;
        }

        .steps .icon-check {
            color: #10b981;
            font-size: 1.2rem;
        }

        .steps .icon-hourglass {
            color: #f59e0b;
            font-size: 1.2rem;
        }

        .steps .icon-lock {
            color: #94a3b8;
            font-size: 1.2rem;
        }

        .steps .done {
            color: #10b981;
            font-weight: 500;
        }

        .steps .pending {
            color: #f59e0b;
            font-weight: 500;
        }

        .steps .locked {
            color: #94a3b8;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            color: #065f46;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .btn-resend {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            width: 100%;
            transition: opacity 0.3s ease;
            font-size: 0.95rem;
        }

        .btn-resend:hover {
            opacity: 0.9;
            color: #fff;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }

        .btn-logout:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .footer-link {
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #94a3b8;
        }

        .footer-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .card-verify {
                padding: 2rem 1.5rem;
            }

            .card-verify h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <div class="card-verify">
        <!-- Icône email -->
        <div class="icon-email">
            <i class="bi bi-envelope-paper-fill"></i>
        </div>

        <!-- Titre -->
        <h1>Confirme ton adresse email</h1>
        <p class="subtitle">
            Un email de confirmation a été envoyé à<br>
            <span class="email-highlight">{{ auth()->user()->email }}</span>
        </p>

        <!-- Étapes -->
        <ul class="steps">
            <li>
                <span class="icon-check"><i class="bi bi-check-circle-fill"></i></span>
                <span class="done">Compte créé avec succès</span>
            </li>
            <li>
                <span class="icon-hourglass"><i class="bi bi-hourglass-split"></i></span>
                <span class="pending">En attente de la confirmation par email</span>
            </li>
            <li>
                <span class="icon-lock"><i class="bi bi-lock-fill"></i></span>
                <span class="locked">Accès à tes cours et devoirs</span>
            </li>
        </ul>

        <!-- Message de succès -->
        @if (session('status') == 'verification-link-sent')
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                Un nouveau lien de vérification a été envoyé.
            </div>
        @endif

        <!-- Boutons -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-resend">
                <i class="bi bi-arrow-repeat me-2"></i> Renvoyer l'email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right me-2"></i> Se déconnecter
            </button>
        </form>

        <div class="footer-link">
            <a href="{{ route('welcome') }}">← Retour à l'accueil</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

