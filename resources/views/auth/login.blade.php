<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - Soutien Scolaire</title>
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
            background: url('{{ asset('images/auth-hero.jpg') }}') center/cover no-repeat;
            position: relative;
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

        .auth-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem;
        }

        /* ===== GAUCHE : BRANDING ARABE ===== */
        .auth-branding {
            flex: 1;
            color: #fff;
            padding: 3rem;
            max-width: 50%;
        }

        .auth-branding .logo-icon {
            font-size: 3.5rem;
            color: #818cf8;
            margin-bottom: 1.5rem;
        }

        .auth-branding h1 {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            font-family: 'Tajawal', sans-serif;
        }

        .auth-branding h1 span {
            background: linear-gradient(135deg, #818cf8, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .auth-branding p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 450px;
            line-height: 1.8;
            font-family: 'Tajawal', sans-serif;
        }

        .auth-branding .features {
            margin-top: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            padding: 0;
        }

        .auth-branding .features li {
            list-style: none;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
            font-family: 'Tajawal', sans-serif;
        }

        .auth-branding .features li i {
            color: #818cf8;
            margin-left: 0.8rem;
        }

        /* ===== DROITE : CARTE CONNEXION ===== */
        .auth-card-wrapper {
            flex: 0 0 420px;
            max-width: 420px;
            margin-left: auto;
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

        .auth-card .card-title {
            color: #fff;
            font-weight: 700;
            font-size: 1.6rem;
            margin-bottom: 0.3rem;
        }

        .auth-card .card-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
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

        .auth-card .form-check-label {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.85rem;
        }

        .auth-card .form-check-input {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .auth-card .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .auth-card .btn-login {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            color: #fff;
        }

        .auth-card .btn-login:hover {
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

        .auth-card .forgot-link {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s ease;
        }

        .auth-card .forgot-link:hover {
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 992px) {
            .auth-wrapper {
                flex-direction: column;
                justify-content: center;
                padding: 1.5rem;
            }

            .auth-branding {
                max-width: 100%;
                padding: 1rem;
                text-align: center;
                margin-bottom: 2rem;
            }

            .auth-branding h1 {
                font-size: 2rem;
            }

            .auth-branding p {
                max-width: 100%;
            }

            .auth-branding .features {
                display: none;
            }

            .auth-card-wrapper {
                flex: 1;
                max-width: 100%;
                width: 100%;
                margin-left: 0;
            }

            .auth-card {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .auth-branding h1 {
                font-size: 1.5rem;
            }

            .auth-branding .logo-icon {
                font-size: 2.5rem;
            }

            .auth-card {
                padding: 1.5rem 1.2rem;
            }

            .auth-card .card-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- ===== GAUCHE : BRANDING ARABE ===== -->
        <div class="auth-branding">
            <div class="logo-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <h1>
                تعلّم <span>بذكاء</span>،<br>
                وتفوق <span>بثقة</span>
            </h1>
            <p>منصتك للرياضيات لتتقدم في دراستك بوتيرتك الخاصة مع أفضل الأساتذة.</p>
            <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i> دروس فيديو تفاعلية</li>
                <li><i class="bi bi-check-circle-fill"></i> واجبات مصححة من قبل الأساتذة</li>
                <li><i class="bi bi-check-circle-fill"></i> متابعة التقدم في الوقت الحقيقي</li>
            </ul>
        </div>

        <!-- ===== DROITE : CARTE CONNEXION ===== -->
        <div class="auth-card-wrapper">
            <div class="auth-card">
                <h2 class="card-title" style="text-align: center;">مرحباً بك</h2>
                <p class="card-subtitle">سجل الدخول للوصول إلى مساحتك</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="exemple@email.com" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">تذكرني</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="forgot-link">نسيت كلمة المرور؟</a>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                    </button>

                    <div class="divider">
                        <span>أو</span>
                    </div>

                    <p class="text-center mb-0">
                        <span style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">ليس لديك حساب؟ </span>
                        <a href="{{ route('register') }}" class="auth-link-bold">إنشاء حساب</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
