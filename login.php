<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (isset($_SESSION['admin_logged'])) { header('Location: dashboard.php'); exit(); }
require_once __DIR__ . '/includes/helpers.php';

$erreurs = [
    'champs_vides'            => 'Veuillez renseigner votre identifiant et votre mot de passe.',
    'identifiants_incorrects' => 'Identifiant ou mot de passe incorrect.',
];
$erreur = isset($_GET['error']) ? ($erreurs[$_GET['error']] ?? $erreurs['identifiants_incorrects']) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion · INPTIC</title>
    <link rel="icon" type="image/png" href="img/logo-arobase.png?v=2">
    <link rel="apple-touch-icon" href="img/logo-arobase.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/app.css?v=<?= filemtime(__DIR__ . '/css/app.css') ?>">
</head>
<body>
<div class="auth">
    <aside class="auth__aside">
        <div class="auth__inner">
            <div class="auth__visual">
                <img src="img/logo-inptic.png" alt="INPTIC — Institut National de la Poste, des Technologies de l'Information et de la Communication">
            </div>
            <span class="eyebrow">Espace administration</span>
            <h2>Le suivi de l'assiduité, <em>clair</em> et à jour.</h2>
            <p>Saisissez les absences, suivez chaque filière et repérez les étudiants en difficulté avant qu'il ne soit trop tard.</p>
            <ul class="auth__points">
                <li><i class="fas fa-chart-simple"></i> Statistiques par filière et par classe</li>
                <li><i class="fas fa-triangle-exclamation"></i> Alerte automatique dès 15h non justifiées</li>
                <li><i class="fas fa-print"></i> Fiches d'assiduité prêtes à imprimer</li>
            </ul>
        </div>
        <div class="auth__copy">&copy; <?= date('Y') ?> INPTIC · Libreville, Gabon</div>
    </aside>

    <main class="auth__main">
        <div class="auth__form">
            <a href="index.php" class="auth__brand" title="Retour au site">
                <img src="img/logo-arobase.png?v=2" alt="Logo INPTIC">
                <span><strong>INPTIC</strong><small>Gestion des absences</small></span>
            </a>
            <h1>Connexion</h1>
            <p>Accès réservé au personnel administratif.</p>

            <?php if ($erreur): ?>
                <div class="alert alert--error"><i class="fas fa-circle-exclamation"></i> <?= e($erreur) ?></div>
            <?php endif; ?>

            <form action="login_process.php" method="POST" class="form-grid">
                <div class="field">
                    <label for="username">Identifiant</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input class="input" type="text" id="username" name="username" placeholder="admin_inptic" required autocomplete="username" autofocus>
                    </div>
                </div>
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input class="input" type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="pw-toggle" aria-label="Afficher le mot de passe"
                                onclick="var p=document.getElementById('password'); p.type = p.type==='password' ? 'text' : 'password'; this.firstElementChild.classList.toggle('fa-eye-slash');">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="caps-warn" id="caps-warn"><i class="fas fa-triangle-exclamation"></i> Majuscules activées</div>
                </div>
                <button type="submit" class="btn btn--primary btn--block" id="btn-login">Se connecter <i class="fas fa-arrow-right"></i></button>
            </form>

            <a href="index.php" class="auth__back"><i class="fas fa-arrow-left"></i> Retour au site</a>
        </div>
    </main>
</div>
<script>
// Avertit si la touche Majuscules est activée, et indique le chargement à l'envoi
(function () {
    var pw = document.getElementById('password'), warn = document.getElementById('caps-warn');
    ['keydown', 'keyup'].forEach(function (t) {
        pw.addEventListener(t, function (e) {
            if (e.getModifierState) warn.classList.toggle('is-on', e.getModifierState('CapsLock'));
        });
    });
    pw.addEventListener('blur', function () { warn.classList.remove('is-on'); });
    document.querySelector('.auth form').addEventListener('submit', function () {
        var b = document.getElementById('btn-login');
        b.classList.add('is-loading');
        b.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Connexion…';
    });
})();
</script>
</body>
</html>
