<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>نسيت كلمة المرور </title>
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
            max-width: 420px;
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
            font-size: 1.6rem;
            margin-bottom: 0.3rem;
            text-align: center;
        }

        .auth-card .card-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .auth-card .form-label {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 0.8rem;
        }

        .auth-card .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 0.7rem 1rem;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .auth-card .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .auth-card .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.25);
            color: #fff;
        }

        .auth-card .btn-send {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            color: #fff;
            margin-top: 0.5rem;
        }

        .auth-card .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.35);
        }

        .auth-card .auth-link {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }

        .auth-card .auth-link:hover {
            color: #818cf8;
        }

        .auth-card .auth-link-bold {
            color: #818cf8;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-card .auth-link-bold:hover {
            color: #a78bfa;
            text-decoration: underline;
        }

        .auth-card .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: rgba(255, 255, 255, 0.25);
            font-size: 0.75rem;
            margin: 1.5rem 0;
        }

        .auth-card .divider::before,
        .auth-card .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        /* Message de succès */
        .auth-card .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #34d399;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
            text-align: center;
        }

        /* Message d'erreur */
        .auth-card .alert-danger {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
            text-align: center;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 1.8rem 1.2rem;
            }

            .auth-card .card-title {
                font-size: 1.3rem;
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
           <h2 class="card-title" style="font-size: 1.2rem;">نسيت كلمة المرور</h2>
            <p class="card-subtitle">أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة التعيين</p>

            <!-- Message de succès -->
            @if (session('status'))
                <div class="alert-success mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('status') }}
                </div>
            @endif

            <!-- Message d'erreur -->
            @if ($errors->any())
                <div class="alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="exemple@email.com" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn-send">
                    <i class="bi bi-envelope-paper"></i> إرسال رابط إعادة التعيين
                </button>

                <div class="divider">
                    <span>أو</span>
                </div>

                <p class="text-center mb-0">
                    <span style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">تذكرت كلمة المرور؟ </span>
                    <a href="{{ route('login') }}" class="auth-link-bold">تسجيل الدخول</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
