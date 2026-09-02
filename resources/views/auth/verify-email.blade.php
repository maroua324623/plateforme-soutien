<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تأكيد البريد الإلكتروني - Soutien Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Tajawal', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('{{ asset('images/auth-hero.jpg') }}') center/cover no-repeat;
            position: relative;
            padding: 1rem;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .auth-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 2.5rem 2.2rem;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
        }

        .auth-card .logo {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .auth-card .logo h2 {
            color: #fff;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .auth-card .logo h2 i {
            color: #818cf8;
        }

        .auth-card .logo p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        .auth-card .card-title {
            color: #fff;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .auth-card .card-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.95rem;
            text-align: center;
            margin-bottom: 1.8rem;
            line-height: 1.6;
        }

        .auth-card .card-subtitle i {
            color: #fbbf24;
            margin-left: 0.3rem;
        }

        .auth-card .info-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.8rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .auth-card .info-box .icon-big {
            font-size: 2.5rem;
            color: #818cf8;
            display: block;
            margin-bottom: 0.5rem;
        }

        .auth-card .info-box p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        .auth-card .info-box .email-highlight {
            color: #fff;
            font-weight: 600;
        }

        .auth-card .btn-resend {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            color: #fff;
            margin-bottom: 0.8rem;
        }

        .auth-card .btn-resend:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.35);
        }

        .auth-card .btn-resend:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .auth-card .btn-logout {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.65rem;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .auth-card .btn-logout:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .auth-card .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: rgba(255, 255, 255, 0.2);
            font-size: 0.75rem;
            margin: 1.2rem 0;
        }

        .auth-card .divider::before,
        .auth-card .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Message de succès */
        .auth-card .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.15);
            color: #34d399;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 1.2rem;
        }

        .auth-card .alert-success i {
            margin-left: 0.5rem;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 1.8rem 1.2rem;
            }

            .auth-card .card-title {
                font-size: 1.2rem;
            }

            .auth-card .logo h2 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <!-- Logo -->
            <div class="logo">
                <h2><i class="bi bi-mortarboard-fill"></i> منصة الرياضيات</h2>
            </div>

            <!-- Titre -->
            <h2 class="card-title">✅ تأكيد البريد الإلكتروني</h2>
            <p class="card-subtitle">
                <i class="bi bi-info-circle"></i>
                خطوة أخيرة قبل البدء : تأكيد بريدك الإلكتروني
            </p>

            <!-- Message de succès (si le lien a été renvoyé) -->
            @if (session('status') == 'verification-link-sent')
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ __('تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.') }}
                </div>
            @endif

            <!-- Info box -->
            <div class="info-box">
                <span class="icon-big"><i class="bi bi-envelope-paper-fill"></i></span>
                <p>
                    تم إرسال رابط التأكيد إلى<br>
                    <span class="email-highlight">{{ auth()->user()->email }}</span>
                </p>
                <p style="font-size: 0.85rem; margin-top: 0.5rem; color: rgba(255,255,255,0.4);">
                    اضغط على الرابط في البريد الإلكتروني لتفعيل حسابك
                </p>
            </div>

            <!-- Formulaire de renvoi -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn-resend" id="resendBtn">
                    <i class="bi bi-envelope-paper"></i> إعادة إرسال رابط التأكيد
                </button>
            </form>

            <div class="divider">
                <span>أو</span>
            </div>

            <!-- Déconnexion -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </div>

    <script>
        // Empêcher le double clic sur le bouton de renvoi
        document.getElementById('resendBtn')?.addEventListener('click', function(e) {
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> جاري الإرسال...';
            setTimeout(() => {
                this.disabled = false;
                this.innerHTML = '<i class="bi bi-envelope-paper"></i> إعادة إرسال رابط التأكيد';
            }, 5000);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
