<?php
// Page d'accueil : présente d'abord la plateforme de gestion de la scolarité (cahier des charges),
// puis l'institut et ses formations.
$h = fn($v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

// État réel de chaque module dans l'application actuelle
$etats = [
    'ok'   => ['Disponible',          'st--ok'],
    'part' => ['Disponible en partie', 'st--part'],
    'soon' => ['Prévu',               'st--soon'],
];

$modules = [
    ['id' => 'inscriptions', 'icon' => 'fa-id-card', 'nom' => 'Inscriptions', 'sous' => 'Gestion des inscriptions des étudiants', 'etat' => 'part',
     'desc' => "Un dossier numérique unique pour chaque étudiant, de l'inscription à la fin du cursus.",
     'fonctions' => ['Création et gestion des dossiers étudiants', "Attribution automatique d'un matricule", "Filières, options et niveaux d'études", 'Recherche multicritère des étudiants', 'Mise à jour des informations administratives', 'Importation et exportation des données'],
     'profils' => 'administrateur, responsable de la scolarité.'],
    ['id' => 'classes', 'icon' => 'fa-calendar-week', 'nom' => 'Classes & emplois du temps', 'sous' => 'Organisation pédagogique par département', 'etat' => 'soon',
     'desc' => 'Organiser les classes, les matières et les salles. Chaque chef de département établit les emplois du temps de son département.',
     'fonctions' => ['Création et gestion des classes', 'Affectation des étudiants aux classes', "Unités d'enseignement (UE) et matières", 'Élaboration des emplois du temps', 'Affectation des salles de cours', 'Consultation et impression des emplois du temps'],
     'profils' => 'chefs de département (emplois du temps), responsable de la scolarité (classes), enseignants (consultation).'],
    ['id' => 'enseignants', 'icon' => 'fa-chalkboard-user', 'nom' => 'Enseignants', 'sous' => 'Gestion des enseignants', 'etat' => 'soon',
     'desc' => 'Suivre le corps enseignant, ses spécialités et ses charges horaires.',
     'fonctions' => ['Enregistrement des enseignants', 'Profils et spécialités', 'Affectation aux matières et aux classes', 'Consultation des charges horaires', 'Historique des enseignements dispensés'],
     'profils' => 'administrateur, responsable de la scolarité.'],
    ['id' => 'notes', 'icon' => 'fa-square-poll-vertical', 'nom' => 'Notes', 'sous' => 'Gestion des notes', 'etat' => 'soon',
     'desc' => 'Saisir les évaluations une seule fois : les moyennes et classements se calculent seuls.',
     'fonctions' => ['Saisie des notes par matière', 'Contrôles continus, travaux pratiques et examens', 'Calcul automatique des moyennes', 'Prise en compte des coefficients', 'Moyennes semestrielles et annuelles', 'Classement automatique des étudiants'],
     'profils' => 'enseignants (saisie), responsable de la scolarité.'],
    ['id' => 'bulletins', 'icon' => 'fa-file-lines', 'nom' => 'Bulletins', 'sous' => 'Génération des bulletins', 'etat' => 'soon',
     'desc' => 'Des bulletins produits automatiquement, validés par la direction, prêts à imprimer.',
     'fonctions' => ['Génération automatique des bulletins individuels', 'Moyennes par matière et moyenne générale', 'Mention et décision du jury', 'Exportation en PDF', 'Impression des bulletins'],
     'profils' => 'responsable de la scolarité, direction (validation).'],
    ['id' => 'absences', 'icon' => 'fa-user-clock', 'nom' => 'Absences', 'sous' => "Suivi de l'assiduité", 'etat' => 'ok',
     'desc' => "Le module déjà en service : saisie des absences, alertes et statistiques par filière.",
     'fonctions' => ['Saisie rapide des absences', 'Absences justifiées ou non justifiées', 'Alerte dès 15 heures non justifiées', 'Statistiques par filière et par classe', "Fiches d'assiduité imprimables"],
     'profils' => 'surveillant général, responsables de filière.'],
];

$profils = [
    ['fa-user-shield', 'Administrateur', ["Gestion complète de l'application", 'Gestion des utilisateurs et des droits d\'accès']],
    ['fa-user-tie', 'Responsable de la scolarité', ['Gestion des inscriptions', 'Gestion des classes', 'Production des rapports académiques']],
    ['fa-sitemap', 'Chef de département', ['Élaboration des emplois du temps de son département', 'Accès limité aux classes de son département']],
    ['fa-chalkboard-user', 'Enseignant', ['Consultation des classes attribuées', 'Saisie et modification des notes']],
    ['fa-building-columns', 'Direction', ['Consultation des statistiques académiques', 'Validation des bulletins']],
];

$poles = [
    ['id' => 'reseaux', 'icon' => 'fa-tower-broadcast', 'nom' => 'Réseaux & télécoms', 'sous' => 'Département Réseaux et Systèmes Numériques',
     'desc' => 'Concevoir, administrer et sécuriser les infrastructures qui font fonctionner le numérique.',
     'badge' => 'Priorité de la rentrée 2026-2027',
     'parcours' => [['fa-shield-halved', 'Administration et sécurité des réseaux'], ['fa-satellite-dish', 'Réseaux et télécommunications']],
     'metiers' => 'administrateur réseau, technicien télécoms, spécialiste en sécurité des systèmes.'],
    ['id' => 'info', 'icon' => 'fa-code', 'nom' => 'Génie informatique', 'sous' => 'Développement et données',
     'desc' => 'Développer des applications et organiser les données des entreprises et administrations.',
     'badge' => null,
     'parcours' => [['fa-database', "Système d'information et bases de données"], ['fa-diagram-project', "Développement d'applications réparties"], ['fa-globe', 'Webmastering']],
     'metiers' => 'développeur, administrateur de bases de données, webmaster.'],
    ['id' => 'digital', 'icon' => 'fa-bullhorn', 'nom' => 'Digital & commerce', 'sous' => 'Management des TIC',
     'desc' => "Vendre, communiquer et piloter des projets à l'ère du numérique.",
     'badge' => null,
     'parcours' => [['fa-hashtag', 'Communication et marketing digital'], ['fa-cart-shopping', 'E-commerce'], ['fa-handshake', 'Techniques de commercialisation']],
     'metiers' => 'chargé de communication digitale, responsable e-commerce, commercial.'],
    ['id' => 'audio', 'icon' => 'fa-clapperboard', 'nom' => 'Audiovisuel', 'sous' => "Métiers de l'audiovisuel",
     'desc' => "Capter, réaliser et monter des contenus pour la télévision, le web et l'événementiel.",
     'badge' => null,
     'parcours' => [['fa-headphones', 'Image et son'], ['fa-film', 'Réalisation, production, script'], ['fa-scissors', 'Montage']],
     'metiers' => 'technicien image et son, assistant réalisateur, monteur.'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPTIC · Plateforme de gestion de la scolarité et des notes</title>
    <meta name="description" content="Plateforme numérique de l'INPTIC (Libreville) pour centraliser les inscriptions, les classes et emplois du temps, les enseignants, les notes, les bulletins et l'assiduité.">
    <meta name="theme-color" content="#08074A">
    <link rel="icon" type="image/png" href="img/logo-arobase.png?v=2">
    <link rel="apple-touch-icon" href="img/logo-arobase.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/app.css?v=<?= filemtime(__DIR__ . '/css/app.css') ?>">
    <link rel="stylesheet" href="css/accueil.css?v=<?= filemtime(__DIR__ . '/css/accueil.css') ?>">
    <style>html { scroll-behavior: smooth; scroll-padding-top: 84px; }</style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="home">

<div class="progress" aria-hidden="true"></div>

<!-- ═════════════ NAVIGATION ═════════════ -->
<nav class="hnav" aria-label="Navigation principale">
    <div class="wrap hnav__in">
        <a href="index.php" class="hnav__logo" aria-label="INPTIC — accueil">
            <img src="img/logo-inptic.png" alt="INPTIC">
        </a>
        <button class="hnav__burger" type="button" aria-label="Menu" aria-expanded="false"><i class="fas fa-bars"></i></button>
        <div class="hnav__links">
            <a href="#modules">Modules</a>
            <a href="#profils">Profils</a>
            <a href="#benefices">Bénéfices</a>
            <a href="#institut">L'institut</a>
            <a href="#formations">Formations</a>
            <a href="login.php" class="btn btn--light btn--sm"><i class="fas fa-lock"></i> Se connecter</a>
        </div>
    </div>
</nav>

<!-- ═════════════ HERO ═════════════ -->
<header class="hero2">
    <div class="aurora" aria-hidden="true"><span class="a1"></span><span class="a2"></span><span class="a3"></span><span class="a4"></span></div>
    <div class="grid-bg" aria-hidden="true"></div>

    <div class="wrap hero2__grid">
        <div>
            <span class="pill reveal"><b>INPTIC</b> Plateforme de gestion de la scolarité et des notes</span>
            <h1 class="reveal" style="--d:.08s">
                Gérez les<br>
                <span class="rotator"><span class="rotator__word" data-words="inscriptions|notes|bulletins|classes|enseignants|absences">inscriptions</span><span class="caret" aria-hidden="true"></span></span><br>
                sans papier
            </h1>
            <p class="hero2__lead reveal" style="--d:.16s">
                Une plateforme numérique sécurisée pour centraliser et automatiser la gestion des étudiants,
                des enseignants, des emplois du temps, des évaluations et des bulletins de l'INPTIC.
            </p>
            <div class="hero2__cta reveal" style="--d:.24s">
                <a href="login.php" class="btn btn--white"><i class="fas fa-lock"></i> Se connecter</a>
                <a href="#modules" class="btn btn--glass">Découvrir les modules <i class="fas fa-arrow-down"></i></a>
            </div>
            <div class="hero2__trust reveal" style="--d:.32s">
                <div><b>6 modules</b>de l'inscription au bulletin</div>
                <div><b>5 profils</b>chacun ses droits</div>
                <div><b>Responsive</b>ordinateur, tablette, mobile</div>
            </div>
        </div>

        <div class="stage" aria-hidden="true">
            <div class="stage__ring r1"><i></i></div>
            <div class="stage__ring r2"><i></i></div>
            <img class="stage__logo" src="img/logo-arobase.png?v=2" alt="" data-depth="14">

            <div class="float float--a" data-depth="34">
                <small>Exemple · bulletin S1</small>
                <b class="big">14,25 <span style="font-size:1.2rem;color:var(--muted)">/ 20</span></b>
                <span style="font-size:.85rem;color:var(--ink-2)">Mention Bien · Admis</span>
                <div class="bar"><span style="width:71%"></span></div>
            </div>
            <div class="float float--c" data-depth="22">
                <small>Exemple · emploi du temps</small>
                <b class="big">Lundi 08 h 00</b>
                <div class="row"><i class="fas fa-location-dot"></i> Réseaux · salle B12</div>
            </div>
        </div>
    </div>

    <a href="#modules" class="scroll-hint" aria-label="Défiler"><span></span>Défiler</a>
</header>

<!-- ═════════════ MODULES ═════════════ -->
<section class="sec" id="modules">
    <div class="wrap">
        <div class="sec__head reveal">
            <span class="eyebrow">Fonctionnalités</span>
            <h2>Six modules, une seule plateforme</h2>
            <p>De l'inscription de l'étudiant à l'impression de son bulletin. Choisissez un module pour voir ce qu'il permet.</p>
        </div>

        <div class="tabs reveal">
            <div class="tabs__list" role="tablist" aria-label="Modules de la plateforme">
                <?php foreach ($modules as $n => $m): [$lib, $cls] = $etats[$m['etat']]; ?>
                <button class="tab" role="tab" id="tab-<?= $m['id'] ?>" aria-controls="panel-<?= $m['id'] ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" tabindex="<?= $n === 0 ? '0' : '-1' ?>">
                    <i class="fas <?= $m['icon'] ?>"></i>
                    <span><b><?= $h($m['nom']) ?></b><small><span class="dot <?= $cls ?>"></span><?= $lib ?></small></span>
                </button>
                <?php endforeach; ?>
            </div>
            <div>
                <?php foreach ($modules as $n => $m): [$lib, $cls] = $etats[$m['etat']]; ?>
                <div class="panel" role="tabpanel" id="panel-<?= $m['id'] ?>" aria-labelledby="tab-<?= $m['id'] ?>" <?= $n === 0 ? '' : 'hidden' ?>>
                    <div class="panel__top">
                        <div>
                            <span class="eyebrow"><?= $h($m['sous']) ?></span>
                            <h3><?= $h($m['nom']) ?></h3>
                            <p><?= $h($m['desc']) ?></p>
                        </div>
                        <span class="status <?= $cls ?>"><?= $lib ?></span>
                    </div>
                    <div class="tracks">
                        <?php foreach ($m['fonctions'] as $f): ?>
                            <div class="track"><i class="fas fa-check"></i> <?= $h($f) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="panel__jobs"><b>Profils concernés :</b> <?= $h($m['profils']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ PROFILS ═════════════ -->
<section class="sec sec--dark" id="profils">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Profils utilisateurs</span>
            <h2>Chacun voit ce qui le concerne</h2>
            <p>Les droits d'accès sont définis par profil : personne n'accède à plus que ce dont il a besoin.</p>
        </div>
        <div class="roles">
            <?php foreach ($profils as $i => [$icon, $nom, $droits]): ?>
            <div class="role reveal" style="--d:<?= $i * .1 ?>s">
                <div class="role__icon"><i class="fas <?= $icon ?>"></i></div>
                <h3><?= $h($nom) ?></h3>
                <ul>
                    <?php foreach ($droits as $d): ?><li><i class="fas fa-check"></i> <?= $h($d) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═════════════ BÉNÉFICES ═════════════ -->
<section class="sec sec--tint" id="benefices">
    <div class="wrap platform">
        <div>
            <span class="eyebrow reveal">Bénéfices pour l'INPTIC</span>
            <h2 class="reveal" style="font-size:clamp(2.1rem,4vw,3rem)">Moins de papier, plus de fiabilité</h2>
            <p class="reveal" style="color:var(--muted);margin-top:12px">Une gestion académique plus efficace, plus traçable et de meilleure qualité.</p>
            <div class="platform__list">
                <div class="platform__item reveal"><i class="fas fa-rocket"></i><div><b>Gestion académique modernisée</b><p>Toutes les opérations de scolarité réunies dans un seul outil.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-hand-sparkles"></i><div><b>Moins de tâches manuelles</b><p>Matricules, moyennes, classements et bulletins calculés automatiquement.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-circle-check"></i><div><b>Résultats fiables</b><p>Coefficients appliqués sans erreur de recopie ni de calcul.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-bolt"></i><div><b>Information disponible tout de suite</b><p>Statistiques et rapports académiques à jour, en quelques clics.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-clock-rotate-left"></i><div><b>Gain de temps</b><p>Bulletins et rapports produits en minutes plutôt qu'en jours.</p></div></div>
            </div>
            <a href="login.php" class="btn btn--primary reveal" style="margin-top:26px;height:50px;padding:0 24px">Accéder à la plateforme <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="reveal" aria-hidden="true">
            <div class="screen">
                <div class="screen__bar"><i></i><i></i><i></i></div>
                <div class="screen__body">
                    <div class="screen__side"><img class="lg" src="img/logo-arobase.png?v=2" alt=""><span class="on"></span><span></span><span></span><span style="width:70%"></span><span></span></div>
                    <div class="screen__main">
                        <div class="screen__kpis">
                            <div><b>156</b><small>Étudiants</small></div>
                            <div><b>12,8</b><small>Moyenne</small></div>
                            <div><b>148</b><small>Bulletins</small></div>
                        </div>
                        <div class="screen__chart">
                            <?php foreach ([40, 65, 50, 85, 60, 75, 45, 90, 55] as $j => $hh): ?><span style="height:<?= $hh ?>%;animation-delay:<?= $j * .07 ?>s"></span><?php endforeach; ?>
                        </div>
                        <div class="screen__rows"><div><i></i><em></em><u></u></div><div><i></i><em></em><u></u></div><div><i></i><em></em><u></u></div></div>
                    </div>
                </div>
            </div>
            <p class="screen__note">Illustration · données fictives</p>
        </div>
    </div>
</section>

<!-- ═════════════ SÉCURITÉ & ACCÈS ═════════════ -->
<section class="sec" id="securite">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Sécurité et accès</span>
            <h2>Des données académiques protégées</h2>
            <p>Une application web accessible partout, sans rien installer, et pensée pour protéger les informations des étudiants.</p>
        </div>
        <div class="secu">
            <div class="secu__grid">
                <div class="secu__item reveal"><i class="fas fa-key"></i><b>Authentification sécurisée</b></div>
                <div class="secu__item reveal" style="--d:.06s"><i class="fas fa-user-lock"></i><b>Rôles et permissions</b></div>
                <div class="secu__item reveal" style="--d:.12s"><i class="fas fa-cloud-arrow-up"></i><b>Sauvegarde automatique</b></div>
                <div class="secu__item reveal" style="--d:.18s"><i class="fas fa-list-check"></i><b>Journal des opérations sensibles</b></div>
                <div class="secu__item reveal" style="--d:.24s"><i class="fas fa-shield-halved"></i><b>Protection des données académiques</b></div>
            </div>
            <div class="devices reveal">
                <div class="devices__icons">
                    <span><i class="fas fa-laptop"></i>Ordinateur</span>
                    <span><i class="fas fa-tablet-screen-button"></i>Tablette</span>
                    <span><i class="fas fa-mobile-screen-button"></i>Smartphone</span>
                </div>
                <p><b>Application web responsive :</b> la même plateforme s'adapte à chaque écran.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ L'INSTITUT (version courte) ═════════════ -->
<section class="sec sec--tint" id="institut">
    <div class="wrap about2">
        <div>
            <span class="eyebrow reveal">L'institut</span>
            <h2 class="reveal" style="font-size:clamp(2.1rem,4vw,3.2rem)">Le pôle public des métiers du numérique au Gabon</h2>
            <p class="reveal">
                L'Institut National de la Poste, des Technologies de l'Information et de la Communication est un
                établissement public d'enseignement supérieur installé à Libreville, quartier Gros-Bouquet.
            </p>
            <p class="reveal">
                En juin 2026, une convention avec l'ARCEP a prévu 5 milliards de FCFA pour moderniser l'institut,
                autour de l'IA, de la cybersécurité, du cloud et de la data.
            </p>
            <blockquote class="quote reveal">
                <p>Nous avons décidé de proposer des formations axées sur les Réseaux et Télécommunications, mais aussi sur le Génie Informatique avec deux spécialités : le développement d'applications réparties et la gestion des bases de données.</p>
                <footer>
                    <div class="avatar">LB</div>
                    <div><b>Landry Badiali</b>Directeur général de l'INPTIC · concours 2026</div>
                </footer>
            </blockquote>
        </div>
        <div>
            <div class="kpis kpis--2 reveal">
                <div class="kpi"><i class="fas fa-user-graduate kpi__icon"></i><div class="kpi__num" data-count="1149">0</div><p>candidats au concours d'entrée 2026-2027</p></div>
                <div class="kpi"><i class="fas fa-chair kpi__icon"></i><div class="kpi__num"><small>~</small><span data-count="300">0</span></div><p>places au maximum pour la rentrée</p></div>
                <div class="kpi"><i class="fas fa-filter kpi__icon"></i><div class="kpi__num">1<small> / </small>4</div><p>candidat admis : une sélection exigeante</p></div>
                <div class="kpi"><i class="fas fa-coins kpi__icon"></i><div class="kpi__num"><span data-count="5">0</span><small> Mds</small></div><p>de FCFA prévus par la convention avec l'ARCEP</p></div>
            </div>
            <p class="kpis__note">Sources : Gabon Media Time (août 2026), Gabonreview (juin 2026).</p>
        </div>
    </div>
</section>

<!-- ═════════════ FORMATIONS ═════════════ -->
<section class="sec" id="formations">
    <div class="wrap">
        <div class="sec__head reveal">
            <span class="eyebrow">Formations</span>
            <h2>Quatre pôles, une dizaine de parcours</h2>
            <p>Admission sur concours, après un baccalauréat scientifique ou STI. Choisissez un pôle pour voir ses parcours.</p>
        </div>
        <div class="tabs reveal">
            <div class="tabs__list" role="tablist" aria-label="Pôles de formation">
                <?php foreach ($poles as $n => $p): ?>
                <button class="tab" role="tab" id="tab-<?= $p['id'] ?>" aria-controls="panel-<?= $p['id'] ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" tabindex="<?= $n === 0 ? '0' : '-1' ?>">
                    <i class="fas <?= $p['icon'] ?>"></i>
                    <span><b><?= $h($p['nom']) ?></b><small><?= count($p['parcours']) ?> parcours</small></span>
                </button>
                <?php endforeach; ?>
            </div>
            <div>
                <?php foreach ($poles as $n => $p): ?>
                <div class="panel" role="tabpanel" id="panel-<?= $p['id'] ?>" aria-labelledby="tab-<?= $p['id'] ?>" <?= $n === 0 ? '' : 'hidden' ?>>
                    <div class="panel__top">
                        <div>
                            <span class="eyebrow"><?= $h($p['sous']) ?></span>
                            <h3><?= $h($p['nom']) ?></h3>
                            <p><?= $h($p['desc']) ?></p>
                        </div>
                        <?php if ($p['badge']): ?><span class="panel__badge"><i class="fas fa-star"></i> <?= $h($p['badge']) ?></span><?php endif; ?>
                    </div>
                    <div class="tracks">
                        <?php foreach ($p['parcours'] as $t): ?>
                            <div class="track"><i class="fas <?= $t[0] ?>"></i> <?= $h($t[1]) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="panel__jobs"><b>Exemples de métiers :</b> <?= $h($p['metiers']) ?></div>
                </div>
                <?php endforeach; ?>
                <p class="kpis__note">Liste indicative des parcours de licence (annuaire d'orientation Ogooué Éducation). L'offre officielle est publiée par l'institut.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ FAQ ═════════════ -->
<section class="sec sec--tint" id="faq">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Questions fréquentes</span>
            <h2>Vous vous posez des questions ?</h2>
        </div>
        <div class="faq">
            <details class="reveal" open>
                <summary>Qui peut se connecter à la plateforme ?</summary>
                <div class="ans">Le personnel de l'INPTIC disposant d'identifiants fournis par l'administration. Aujourd'hui, l'accès est ouvert au surveillant général et aux responsables de filière ; les profils administrateur, responsable de la scolarité, chef de département, enseignant et direction sont prévus.</div>
            </details>
            <details class="reveal">
                <summary>Quels modules sont déjà utilisables ?</summary>
                <div class="ans">Le suivi des absences est en service, ainsi que la gestion des dossiers étudiants (inscription, modification, consultation). Les classes et emplois du temps, les enseignants, les notes et les bulletins sont prévus : leur état est indiqué dans la <a href="#modules">liste des modules</a>.</div>
            </details>
            <details class="reveal">
                <summary>Qui établit les emplois du temps ?</summary>
                <div class="ans">L'INPTIC est organisé en départements. Chaque chef de département établit les emplois du temps de son département et ne voit que ses propres classes.</div>
            </details>
            <details class="reveal">
                <summary>Faut-il installer un logiciel ?</summary>
                <div class="ans">Non. C'est une application web : un navigateur suffit, sur ordinateur, tablette ou smartphone.</div>
            </details>
            <details class="reveal">
                <summary>Les données des étudiants sont-elles protégées ?</summary>
                <div class="ans">Oui : connexion par identifiant et mot de passe, droits d'accès limités selon le profil, et chaque responsable de filière ne voit que ses propres étudiants.</div>
            </details>
            <details class="reveal">
                <summary>Comment intégrer l'INPTIC ?</summary>
                <div class="ans">Avec un baccalauréat général scientifique ou un bac STI, puis en réussissant le concours d'entrée. Pour 2026-2027, environ 300 places ont été annoncées pour 1 149 candidats.</div>
            </details>
            <details class="reveal">
                <summary>Où trouver les informations officielles (dates, frais, contacts) ?</summary>
                <div class="ans">Sur le <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener">site officiel de l'INPTIC</a> et sur sa <a href="https://www.facebook.com/Inptic-Gabon-372666709422771" target="_blank" rel="noopener">page Facebook</a>.</div>
            </details>
        </div>
    </div>
</section>

<!-- ═════════════ APPEL À L'ACTION ═════════════ -->
<section class="wrap" style="margin-top:110px">
    <div class="cta2 reveal">
        <div>
            <h2>Vous faites partie du personnel de l'INPTIC ?</h2>
            <p>Connectez-vous avec vos identifiants pour accéder à votre espace.</p>
        </div>
        <div class="cta2__btns">
            <a href="login.php" class="btn btn--white"><i class="fas fa-lock"></i> Se connecter</a>
            <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener" class="btn btn--glass">Site officiel de l'INPTIC <i class="fas fa-arrow-up-right-from-square"></i></a>
        </div>
    </div>
</section>

<!-- ═════════════ PIED DE PAGE ═════════════ -->
<footer class="hfoot">
    <div class="wrap">
        <div class="hfoot__grid">
            <div>
                <span class="hfoot__logo"><img src="img/logo-inptic.png" alt="INPTIC"></span>
                <p>Plateforme de gestion de la scolarité et des notes de l'Institut National de la Poste, des Technologies de l'Information et de la Communication, Libreville, Gabon.</p>
                <div class="hfoot__social">
                    <a href="https://www.facebook.com/Inptic-Gabon-372666709422771" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener" aria-label="Site officiel"><i class="fas fa-globe"></i></a>
                </div>
            </div>
            <div>
                <h4>Plateforme</h4>
                <ul>
                    <li><a href="#modules">Modules</a></li>
                    <li><a href="#profils">Profils</a></li>
                    <li><a href="#securite">Sécurité</a></li>
                    <li><a href="login.php">Connexion</a></li>
                </ul>
            </div>
            <div>
                <h4>L'institut</h4>
                <ul>
                    <li><a href="#institut">Présentation</a></li>
                    <li><a href="#formations">Formations</a></li>
                    <li><a href="#faq">Questions fréquentes</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-location-dot"></i>&nbsp; Gros-Bouquet, Libreville</li>
                    <li><a href="https://www.inptic-ga.org/" target="_blank" rel="noopener"><i class="fas fa-globe"></i>&nbsp; inptic-ga.org</a></li>
                </ul>
            </div>
        </div>
        <div class="hfoot__bottom">
            <span>&copy; <?= date('Y') ?> INPTIC · Plateforme de gestion de la scolarité</span>
            <span>Informations publiques issues de
                <a href="https://gabonmediatime.com/libreville-ruee-de-plus-de-1-000-bacheliers-vers-les-metiers-du-numerique-a-linptic/" target="_blank" rel="noopener">Gabon Media Time</a>,
                <a href="https://www.gabonreview.com/inptic-arcep-une-convention-pour-former-les-talents-du-numerique-de-demain/" target="_blank" rel="noopener">Gabonreview</a> et
                <a href="https://www.orientation.ogooue-education.com/listing/institut-national-postes-technologies-information-communication/" target="_blank" rel="noopener">Ogooué Éducation</a>.
            </span>
        </div>
    </div>
</footer>

<button class="to-top" type="button" aria-label="Revenir en haut"><i class="fas fa-arrow-up"></i></button>

<script src="js/accueil.js?v=<?= filemtime(__DIR__ . '/js/accueil.js') ?>"></script>
</body>
</html>
