<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPTIC · Gestion des absences</title>
    <meta name="description" content="Plateforme de suivi des absences de l'Institut National de la Poste, des Technologies de l'Information et de la Communication (Libreville, Gabon).">
    <link rel="icon" href="img/logo-inptic.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/app.css?v=<?= filemtime(__DIR__ . '/css/app.css') ?>">
    <style>html { scroll-behavior: smooth; }</style>
</head>
<body class="site">

<div class="tricolore"></div>
<nav class="site-nav">
    <div class="site-nav__inner">
        <a href="index.php" class="site-nav__logo"><img src="img/logo-inptic.png" alt="INPTIC"></a>
        <div class="site-nav__links">
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#institut">L'institut</a>
            <a href="login.php" class="btn btn--primary"><i class="fas fa-lock"></i> Espace administration</a>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container hero__grid">
        <div>
            <span class="eyebrow">Libreville · Gabon</span>
            <h1>Chaque heure de cours <span>compte.</span></h1>
            <p class="hero__lead">
                La plateforme de l'INPTIC pour enregistrer les absences, suivre l'assiduité
                de chaque filière et accompagner les étudiants avant qu'il ne soit trop tard.
            </p>
            <div class="hero__cta">
                <a href="login.php" class="btn btn--primary">Accéder à la plateforme <i class="fas fa-arrow-right"></i></a>
                <a href="#fonctionnalites" class="btn btn--ghost">Voir les fonctionnalités</a>
            </div>
        </div>

        <!-- Aperçu illustratif de l'interface -->
        <div class="mock" aria-hidden="true">
            <span class="mock__caption">Aperçu · données fictives</span>
            <div class="tricolore"></div>
            <div class="mock__kpis">
                <div class="mock__kpi"><b style="color:var(--brand)">248</b><span>Étudiants</span></div>
                <div class="mock__kpi"><b style="color:var(--red)">37</b><span>Non just.</span></div>
                <div class="mock__kpi"><b style="color:var(--green)">52</b><span>Justifiées</span></div>
            </div>
            <div class="mock__row">
                <div class="avatar">MO</div>
                <div style="flex:1"><div class="cell-person__name" style="font-size:.85rem"><b>MBA</b> Olivia</div><div class="cell-person__meta">Réseaux &amp; Télécoms</div></div>
                <span class="badge badge--ok">Justifiée</span>
            </div>
            <div class="mock__row">
                <div class="avatar">NK</div>
                <div style="flex:1"><div class="cell-person__name" style="font-size:.85rem"><b>NZE</b> Kévin</div><div class="cell-person__meta">Informatique</div></div>
                <span class="badge badge--nj">Non justifiée</span>
            </div>
            <div class="mock__row">
                <div class="avatar">AE</div>
                <div style="flex:1"><div class="cell-person__name" style="font-size:.85rem"><b>ASSOUMOU</b> Emma</div><div class="cell-person__meta">Services postaux</div></div>
                <span class="badge badge--ok">Justifiée</span>
            </div>
            <div class="mock__float"><i class="fas fa-bell"></i> Alerte : 15h non justifiées</div>
        </div>
    </div>
</header>

<section class="band">
    <div class="container band__inner">
        <div class="band__item"><b>15h</b><span>Seuil d'alerte automatique pour les absences non justifiées</span></div>
        <div class="band__item"><b>1 clic</b><span>Pour imprimer une fiche d'assiduité ou un registre</span></div>
        <div class="band__item"><b>Par filière</b><span>Chaque responsable ne voit que ses propres étudiants</span></div>
    </div>
</section>

<section class="block block--tint" id="fonctionnalites">
    <div class="container">
        <div class="block__head">
            <span class="eyebrow">Fonctionnalités</span>
            <h2>Tout le suivi pédagogique au même endroit</h2>
            <p>Pensé pour le surveillant général et les responsables de filière.</p>
        </div>
        <div class="features">
            <div class="card feature">
                <div class="feature__icon" style="background:var(--brand-50);color:var(--brand)"><i class="fas fa-chart-simple"></i></div>
                <h3>Tableau de bord</h3>
                <p>Les chiffres clés de l'assiduité par filière et par classe, en un coup d'œil.</p>
            </div>
            <div class="card feature">
                <div class="feature__icon" style="background:var(--green-50);color:var(--green)"><i class="fas fa-user-graduate"></i></div>
                <h3>Dossiers étudiants</h3>
                <p>L'historique complet de chaque étudiant, avec son volume d'heures manquées.</p>
            </div>
            <div class="card feature">
                <div class="feature__icon" style="background:var(--yellow-50);color:#8A7F00"><i class="fas fa-calendar-plus"></i></div>
                <h3>Saisie rapide</h3>
                <p>Recherche par nom, date, volume horaire, motif : une absence s'enregistre en quelques secondes.</p>
            </div>
            <div class="card feature">
                <div class="feature__icon" style="background:var(--red-50);color:var(--red)"><i class="fas fa-shield-halved"></i></div>
                <h3>Accès contrôlé</h3>
                <p>Espace réservé au personnel, avec des droits adaptés à chaque rôle.</p>
            </div>
        </div>
    </div>
</section>

<section class="block" id="institut">
    <div class="container about">
        <div>
            <span class="eyebrow">L'institut</span>
            <h2 style="font-size:2.5rem">Institut National de la Poste, des Technologies de l'Information et de la Communication</h2>
            <p>
                L'INPTIC forme au Gabon les professionnels du numérique, des télécommunications
                et des services postaux.
            </p>
            <p>
                Cette plateforme s'inscrit dans la modernisation de l'administration de l'institut,
                pour un suivi des étudiants plus simple, plus rapide et plus transparent.
            </p>
        </div>
        <div class="card facts">
            <div class="fact">
                <i class="fas fa-graduation-cap"></i>
                <div><small>Filières</small>Informatique, Réseaux &amp; Télécoms, Services postaux, Management numérique</div>
            </div>
            <div class="fact">
                <i class="fas fa-location-dot"></i>
                <div><small>Adresse</small>Libreville, Gabon</div>
            </div>
            <div class="fact">
                <i class="fas fa-phone"></i>
                <div><small>Contact</small>(+241) 011 70 41 82 · contact@inptic.ga</div>
            </div>
        </div>
    </div>
</section>

<footer class="site-foot">
    <div class="container">
        <img src="img/logo-inptic.png" alt="INPTIC">
        <p>&copy; <?= date('Y') ?> INPTIC · Libreville, Gabon<br>Projet de modernisation administrative</p>
    </div>
</footer>

</body>
</html>
