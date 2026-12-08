<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | INPTIC</title>
    <link rel="stylesheet" href="css/style.css?v=2.1">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f1f5f9;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Cercles décoratifs en arrière-plan */
        body::before {
            content: '';
            position: fixed;
            top: -120px; right: -120px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.1) 0%, transparent 65%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; left: -100px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 65%);
            pointer-events: none;
        }

        /* ── Logo en haut ── */
        .logo-top {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 32px;
            text-decoration: none;
        }
        .logo-badge {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(14,165,233,0.4);
        }
        .logo-badge svg { width: 24px; height: 24px; }
        .logo-text { display: flex; flex-direction: column; }
        .logo-text .acronym {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: 1.5px;
            line-height: 1.1;
        }
        .logo-text .fullname {
            font-size: 10px;
            color: #64748b;
            letter-spacing: 0.3px;
        }

        /* ── Carte de connexion ── */
        .auth-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
            position: relative;
            z-index: 1;
        }

        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .lock-icon {
            width: 52px; height: 52px;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 16px;
        }
        .card-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .card-header p {
            font-size: 13px;
            color: #64748b;
        }

        /* ── Message d'erreur ── */
        .error-msg {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            color: #991b1b;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── Formulaire ── */
        .field {
            margin-bottom: 18px;
        }
        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 7px;
        }
        .field input {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: border-color .2s, background .2s;
            font-family: inherit;
        }
        .field input::placeholder { color: #94a3b8; }
        .field input:focus {
            border-color: #0ea5e9;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(14,165,233,0.1);
        }

        /* ── Bouton ── */
        .btn-login {
            width: 100%;
            background: #0ea5e9;
            color: #f0f9ff;
            border: none;
            border-radius: 9px;
            padding: 13px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .15s;
            margin-top: 8px;
            font-family: inherit;
        }
        .btn-login:hover { background: #0284c7; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        /* ── Lien retour ── */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            transition: color .2s;
        }
        .back-link:hover { color: #0ea5e9; }

        /* ── Footer ── */
        .auth-footer {
            margin-top: 28px;
            font-size: 11px;
            color: #64748b;
            text-align: center;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>

    <!-- Logo INPTIC -->
    <a href="index.php" class="logo-top">
        <div class="logo-badge">
            <!-- Icône tech/réseau simplifiée -->
            <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="13" cy="13" r="10" stroke="white" stroke-width="1.5"/>
                <path d="M13 3V23M3 13H23" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <rect x="10" y="10" width="6" height="6" rx="1" fill="#38bdf8"/>
            </svg>
        </div>
        <div class="logo-text">
            <span class="acronym">INPTIC</span>
            <span class="fullname">Inst. National des Postes et des TIC</span>
        </div>
    </a>

    <!-- Carte -->
    <div class="auth-card">
        <div class="card-header">
            <div class="lock-icon"></div>
            <h2>Portail Admin</h2>
            <p>Accès sécurisé INPTIC</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                Identifiants incorrects.
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="field">
                <label for="username">Identifiant admin</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="ex: admin_inptic"
                    required
                    autocomplete="username"
                >
            </div>
            <div class="field">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
            </div>
            <button type="submit" class="btn-login">S'authentifier</button>
        </form>

        <a href="index.php" class="back-link">← Retour sur le site public</a>
    </div>

    <div class="auth-footer">
        &copy; 2026 INPTIC &mdash; Libreville, Gabon
    </div>

</body>
</html>