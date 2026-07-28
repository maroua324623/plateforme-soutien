<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Soutien Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            font-family: 'Inter', sans-serif;
        }

        .card-custom {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: none;
            background: #fff;
            padding: 2rem;
            max-width: 480px;
            width: 100%;
        }

        .btn-primary-custom {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 10px;
            width: 100%;
            transition: opacity 0.3s ease;
        }

        .btn-primary-custom:hover {
            opacity: 0.9;
            color: #fff;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .logo-circle {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .logo-circle i {
            font-size: 2rem;
            color: #fff;
        }

        .input-group-text {
            background: #f8fafc;
            border-right: none;
        }

        .input-group .form-control {
            border-left: none;
        }

        .input-group .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e293b;
        }

        hr {
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <div class="card-custom">
        <div class="text-center mb-4">
            <div class="logo-circle">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <h4 class="fw-bold mb-1">Créer un compte étudiant</h4>
            <p class="text-muted small">Rejoins ta classe et accède à tes cours</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nom -->
            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                        placeholder="Ex: Amina Belkacem" required autofocus>
                </div>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Adresse email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="exemple@email.com" required>
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <hr>

            <!-- Niveau -->
            <div class="mb-3">
                <label class="form-label">Niveau scolaire</label>
                <select name="level_id" id="levelSelect" class="form-select" required>
                    <option value="">-- Sélectionner ton niveau --</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" data-has-streams="{{ $level->has_streams ? '1' : '0' }}"
                            {{ old('level_id') == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
                @error('level_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Filière -->
            <div class="mb-3" id="streamWrapper" style="display:none;">
                <label class="form-label">Filière</label>
                <select name="stream_id" id="streamSelect" class="form-select">
                    <option value="">-- Sélectionner ta filière --</option>
                </select>
                @error('stream_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div id="noStreamInfo" class="alert alert-info" style="display:none;">
                <i class="bi bi-info-circle"></i> Ce niveau est un tronc commun, aucune filière n'est requise.
            </div>

            <hr>

            <!-- Mot de passe -->
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Confirmation -->
            <div class="mb-4">
                <label class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-person-plus me-2"></i> Créer mon compte
            </button>

            <p class="text-center text-muted small mt-3">
                Déjà inscrit ? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Se connecter</a>
            </p>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const levelSelect = document.getElementById('levelSelect');
            const streamWrapper = document.getElementById('streamWrapper');
            const streamSelect = document.getElementById('streamSelect');
            const noStreamInfo = document.getElementById('noStreamInfo');

            levelSelect.addEventListener('change', function() {
                const levelId = this.value;
                const hasStreams = this.options[this.selectedIndex]?.dataset.hasStreams === '1';

                streamSelect.innerHTML = '<option value="">-- Sélectionner ta filière --</option>';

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
                    .catch(err => console.error(err));
            });

            if (levelSelect.value) {
                levelSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
