<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPTIC | Gestion des Absences</title>
    <link rel="stylesheet" href="css/style.css?v=5.0">
    <style>
        /* ── Reset & base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background: #f1f5f9;
            color: #1e293b;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            line-height: 1.6;
        }

        /* ── Navbar ── */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 40px;
            border-bottom: 1px solid #e2e8f0;
            background: rgba(255,255,255,0.95);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }
        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .logo-badge {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(14,165,233,0.4);
            flex-shrink: 0;
        }
        .logo-badge svg { width: 26px; height: 26px; }
        .logo-text { display: flex; flex-direction: column; }
        .logo-text .logo-acronym {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: 1.5px;
            line-height: 1.1;
        }
        .logo-text .logo-full {
            font-size: 10px;
            color: #64748b;
            letter-spacing: 0.4px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-links a {
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            padding: 7px 14px;
            border-radius: 7px;
            transition: color .2s, background .2s;
        }
        .nav-links a:hover { color: #0ea5e9; background: #e0f2fe; }
        .nav-links .btn-admin {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #0ea5e9 !important;
            font-weight: 600;
        }
        .nav-links .btn-admin:hover { background: #bae6fd; }

        /* ── Hero ── */
        .hero {
            min-height: 480px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 24px 60px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.1) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            border-radius: 999px;
            padding: 5px 16px;
            font-size: 12px;
            color: #0ea5e9;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }
        .hero-badge::before {
            content: '';
            width: 6px; height: 6px;
            background: #0ea5e9;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.8); }
        }
        .hero h1 {
            font-size: clamp(30px, 5vw, 50px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 18px;
            background: linear-gradient(135deg, #1e293b 0%, #0ea5e9 45%, #2563eb 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }
        .hero p {
            color: #475569;
            font-size: 15px;
            max-width: 500px;
            margin: 0 auto 36px;
            position: relative;
            z-index: 1;
        }
        .hero-cta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .btn-primary {
            background: #0ea5e9;
            color: #f0f9ff;
            padding: 13px 28px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: background .2s, transform .15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover { background: #0284c7; transform: translateY(-1px); }
        .btn-outline {
            background: #ffffff;
            color: #475569;
            padding: 13px 28px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            transition: background .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .btn-outline:hover { background: #f8fafc; }

        /* ── Stats bar ── */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .stat-item {
            text-align: center;
            padding: 24px 16px;
            border-right: 1px solid #e2e8f0;
        }
        .stat-item:last-child { border-right: none; }
        .stat-num {
            display: block;
            font-size: 28px;
            font-weight: 800;
            color: #0ea5e9;
            margin-bottom: 4px;
        }
        .stat-label { font-size: 12px; color: #64748b; }

        /* ── Features ── */
        .features {
            padding: 64px 40px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .section-tag {
            display: inline-block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0ea5e9;
            margin-bottom: 10px;
        }
        .section-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .section-header p { font-size: 14px; color: #64748b; }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }
        .feat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 20px;
            transition: border-color .2s, transform .2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }
        .feat-card:hover {
            border-color: #0ea5e9;
            transform: translateY(-2px);
        }
        .feat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 20px;
        }
        .feat-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .feat-card p { font-size: 13px; color: #64748b; line-height: 1.6; }

        /* ── About ── */
        .about {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 60px 40px;
        }
        .about-inner {
            max-width: 820px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 48px;
            align-items: start;
        }
        .about-text h2 {
            font-size: 20px;
            font-weight: 700;
            color: #0ea5e9;
            margin-bottom: 16px;
        }
        .about-text p {
            font-size: 14px;
            color: #475569;
            line-height: 1.8;
            margin-bottom: 12px;
        }
        .about-meta { display: flex; flex-direction: column; gap: 13px; padding-top: 4px; }
        .meta-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #475569;
        }
        .meta-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #0ea5e9;
            flex-shrink: 0;
            margin-top: 5px;
        }
        .meta-label { color: #94a3b8; font-size: 11px; display: block; }

        /* ── Footer ── */
        footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 28px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        footer .logo-wrap { gap: 10px; }
        footer .logo-badge { width: 32px; height: 32px; border-radius: 7px; }
        footer .logo-badge svg { width: 18px; height: 18px; }
        footer .logo-acronym { font-size: 13px; color: #1e293b; }
        footer .logo-full { font-size: 10px; color: #64748b; }
        .footer-right { font-size: 12px; color: #64748b; text-align: right; }

        @media (max-width: 640px) {
            .navbar { padding: 14px 20px; }
            .nav-links a:not(.btn-admin) { display: none; }
            .features { padding: 48px 20px; }
            .about { padding: 48px 20px; }
            .about-inner { grid-template-columns: 1fr; gap: 28px; }
            footer { padding: 20px; flex-direction: column; align-items: flex-start; }
            .footer-right { text-align: left; }
        }
    </style>
</head>
<body>

    <!-- ═══ NAVBAR ═══ -->
    <nav class="navbar">
        <a href="index.php" class="logo-wrap">
            <div class="logo-badge">
                <!-- Logo INPTIC : symboles tech et réseau -->
                <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="13" cy="13" r="10" stroke="white" stroke-width="1.5"/>
                    <path d="M13 3V23M3 13H23" stroke="#38bdf8" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="9" y="9" width="8" height="8" rx="1" fill="white"/>
                    <path d="M7 7L19 19M19 7L7 19" stroke="#7dd3fc" stroke-width="1"/>
                </svg>
            </div>
            <div class="logo-text">
                <span class="logo-acronym">INPTIC</span>
                <span class="logo-full">Institut National des Postes et des TIC</span>
            </div>
        </a>
        <div class="nav-links">
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#apropos">À propos</a>
            <a href="login.php" class="btn-admin">Accès Administration</a>
        </div>
    </nav>

    <!-- ═══ HERO ═══ -->
    <header class="hero">
        <div class="hero-badge">
            Libreville, Gabon &nbsp;·&nbsp; Innovation Numérique 2026
        </div>
        <h1>Gestion des Absences<br>Plateforme Digitale INPTIC</h1>
        <p>
            Solution intelligente de monitoring des présences et de gestion du cursus académique 
            pour les futurs leaders du numérique gabonais.
        </p>
        <div class="hero-cta">
            <a href="login.php" class="btn-primary">
                 Portail Admin
            </a>
            <a href="#apropos" class="btn-outline">
                Découvrir l'institut
            </a>
        </div>
    </header>

    <!-- ═══ STATS ═══ -->
    <div class="stats-bar">
        <div class="stat-item">
            <span class="stat-num">Tech</span>
            <span class="stat-label">Focus Innovation</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">8+</span>
            <span class="stat-label">Spécialités IT & Télécoms</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">Real-time</span>
            <span class="stat-label">Base de données synchronisée</span>
        </div>
    </div>

    <!-- ═══ FONCTIONNALITÉS ═══ -->
    <section class="features" id="fonctionnalites">
        <div class="section-header">
            <span class="section-tag">Système</span>
            <h2>Outils d'Administration</h2>
            <p>Une infrastructure robuste pour le suivi pédagogique des étudiants de l'INPTIC.</p>
        </div>
        <div class="features-grid">
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(56,189,248,0.1);"></div>
                <h3>Dashboard Live</h3>
                <p>Statistiques globales sur l'assiduité des promotions en un coup d'œil.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(99,102,241,0.1);"></div>
                <h3>Base Étudiants</h3>
                <p>Gestion centralisée des profils par spécialité (Réseaux, Dév, Télécoms).</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(34,197,94,0.1);"></div>
                <h3>Sécurité Cloud</h3>
                <p>Accès restreint et protection des données personnelles académiques.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(251,146,60,0.1);"></div>
                <h3>Log d'Absences</h3>
                <p>Historique complet avec filtrage dynamique par date et par motif.</p>
            </div>
        </div>
    </section>

    <!-- ═══ À PROPOS ═══ -->
    <section class="about" id="apropos">
        <div class="about-inner">
            <div class="about-text">
                <h2>À propos de l'INPTIC</h2>
                <p>
                    L'Institut National des Postes, des Technologies de l'Information et de la Communication 
                    est le pôle d'excellence du Gabon pour la formation aux métiers du numérique.
                </p>
                <p>
                    Ce portail de gestion des absences s'inscrit dans la transformation digitale 
                    de l'administration de l'institut pour un suivi plus fluide et transparent.
                </p>
            </div>
            <div class="about-meta">
                <div class="meta-row">
                    <span class="meta-dot"></span>
                    <div>
                        <span class="meta-label">Filières</span>
                        Informatique, Réseaux & Télécoms, Services Postaux, Management Numérique
                    </div>
                </div>
                <div class="meta-row">
                    <span class="meta-dot"></span>
                    <div>
                        <span class="meta-label">Localisation</span>
                        Libreville, Gabon
                    </div>
                </div>
                <div class="meta-row">
                    <span class="meta-dot"></span>
                    <div>
                        <span class="meta-label">Contact</span>
                        (+241) 011 70 41 82 / contact@inptic.ga
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FOOTER ═══ -->
    <footer>
        <a href="index.php" class="logo-wrap" style="text-decoration:none;">
            <div class="logo-badge">
                <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="13" cy="13" r="10" stroke="white" stroke-width="1.5"/>
                    <path d="M13 3V23M3 13H23" stroke="#38bdf8" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="logo-text">
                <span class="logo-acronym">INPTIC</span>
                <span class="logo-full">Institut National des Postes et des TIC</span>
            </div>
        </a>
        <div class="footer-right">
            <div>&copy; 2026 INPTIC &mdash; Excellence Numérique au Gabon</div>
            <div style="margin-top:4px;">Projet de Modernisation Administrative &mdash; BTS / Licence</div>
        </div>
    </footer>

</body>
</html>