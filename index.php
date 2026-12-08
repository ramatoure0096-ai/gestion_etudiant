<?php
// Page d'accueil : la plateforme de gestion de la scolarité (cahier des charges), puis l'institut.
$h = fn($v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

// Effectif réel, affiché dans la phrase d'introduction
require_once __DIR__ . '/includes/db.php';
try {
    $nb_etudiants = (int) $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn();
} catch (PDOException $e) {
    $nb_etudiants = 0;
}

// État réel de chaque module dans l'application actuelle
$etats = [
    'ok'   => ['Disponible',           'is-ok'],
    'part' => ['Disponible en partie', 'is-part'],
    'soon' => ['Prévu',                'is-soon'],
];

$modules = [
    ['id' => 'inscriptions', 'nom' => 'Inscriptions', 'etat' => 'part',
     'desc' => "Dossier numérique de chaque étudiant, matricule automatique, filières, niveaux et type d'étudiant."],
    ['id' => 'edt', 'nom' => 'Classes & emplois du temps', 'etat' => 'soon',
     'desc' => 'Classes, matières, salles. Chaque chef de département établit les emplois du temps de son département.'],
    ['id' => 'enseignants', 'nom' => 'Enseignants', 'etat' => 'soon',
     'desc' => 'Profils, spécialités, affectations aux matières et suivi des charges horaires.'],
    ['id' => 'notes', 'nom' => 'Notes', 'etat' => 'soon',
     'desc' => 'Contrôles continus, TP et examens. Moyennes, coefficients et classements calculés seuls.'],
    ['id' => 'bulletins', 'nom' => 'Bulletins', 'etat' => 'soon',
     'desc' => 'Bulletins générés automatiquement, mention et décision du jury, export PDF.'],
    ['id' => 'absences', 'nom' => 'Absences', 'etat' => 'ok',
     'desc' => 'Saisie des absences, justifiées ou non, alerte dès 15 heures et statistiques par filière.'],
];

$profils = [
    ['fa-user-shield', 'Administrateur', ["Gestion complète de l'application", "Utilisateurs et droits d'accès"]],
    ['fa-user-tie', 'Responsable de la scolarité', ['Inscriptions', 'Classes', 'Rapports académiques']],
    ['fa-sitemap', 'Chef de département', ['Emplois du temps de son département', 'Classes de son département']],
    ['fa-chalkboard-user', 'Enseignant', ['Classes attribuées', 'Saisie et modification des notes']],
    ['fa-building-columns', 'Direction', ['Statistiques académiques', 'Validation des bulletins']],
];

$poles = [
    ['fa-tower-broadcast', 'Réseaux & télécoms', 'Département Réseaux et Systèmes Numériques',
     ['Administration et sécurité des réseaux', 'Réseaux et télécommunications'], 'Priorité de la rentrée 2026-2027'],
    ['fa-code', 'Génie informatique', 'Développement et données',
     ["Système d'information et bases de données", "Développement d'applications réparties", 'Webmastering'], null],
    ['fa-bullhorn', 'Digital & commerce', 'Management des TIC',
     ['Communication et marketing digital', 'E-commerce', 'Techniques de commercialisation'], null],
    ['fa-clapperboard', 'Audiovisuel', "Métiers de l'audiovisuel",
     ['Image et son', 'Réalisation, production, script', 'Montage'], null],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPTIC · Plateforme de gestion de la scolarité et des notes</title>
    <meta name="description" content="Plateforme numérique de l'INPTIC (Libreville) pour centraliser les inscriptions, les emplois du temps, les enseignants, les notes, les bulletins et l'assiduité.">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" type="image/png" href="img/logo-arobase.png?v=2">
    <link rel="apple-touch-icon" href="img/logo-arobase.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/app.css?v=<?= filemtime(__DIR__ . '/css/app.css') ?>">
    <link rel="stylesheet" href="css/accueil.css?v=<?= filemtime(__DIR__ . '/css/accueil.css') ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="home">

<div class="h-progress" aria-hidden="true"></div>

<!-- ═════════════ NAVIGATION ═════════════ -->
<nav class="h-nav" aria-label="Navigation principale">
    <div class="h-wrap h-nav__in">
        <a href="index.php" class="h-nav__logo" aria-label="INPTIC — accueil">
            <img src="img/logo-arobase.png?v=2" alt="">
            <span>INPTIC <small>Scolarité</small></span>
        </a>
        <div class="h-nav__links">
            <a href="#modules">Modules</a>
            <a href="#profils">Profils</a>
            <a href="#chiffres">Chiffres</a>
            <a href="#formations">Formations</a>
            <a href="#faq">FAQ</a>
        </div>
        <a href="login.php" class="h-btn h-btn--blue h-btn--sm h-nav__cta">Se connecter</a>
        <button class="h-nav__burger" type="button" aria-label="Menu" aria-expanded="false"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<main>
<!-- ═════════════ HERO ═════════════ -->
<header class="h-hero">
    <div class="h-wrap">
        <div class="h-frame h-hero__frame">
            <img class="h-blob h-blob--l" src="img/logo-arobase.png?v=2" alt="" data-depth="26" aria-hidden="true">
            <img class="h-blob h-blob--r" src="img/logo-arobase.png?v=2" alt="" data-depth="-22" aria-hidden="true">

            <span class="h-tag h-rise" style="--i:0"><span class="h-tag__dot"></span> Plateforme de scolarité · INPTIC</span>
            <h1 class="h-hero__title">
                <span class="h-line"><span class="h-rise" style="--i:1">La scolarité de l'INPTIC,</span></span>
                <span class="h-line"><span class="h-rise" style="--i:2">simple et centralisée</span></span>
            </h1>
            <p class="h-hero__lead h-rise" style="--i:3">
                Inscriptions, emplois du temps, enseignants, notes, bulletins et assiduité :
                une plateforme sécurisée pour toute la gestion académique.
            </p>
            <div class="h-hero__cta h-rise" style="--i:4">
                <a href="login.php" class="h-btn h-btn--blue">Se connecter <i class="fas fa-arrow-right"></i></a>
                <a href="#modules" class="h-btn h-btn--light">Découvrir les modules</a>
            </div>

            <div class="h-strip h-rise" style="--i:5">
                <span>Réseaux &amp; télécoms</span>
                <span>Génie informatique</span>
                <span>Management des TIC</span>
                <span>Audiovisuel</span>
                <span>Initial 1</span>
                <span>Initial 2</span>
            </div>
        </div>
    </div>
</header>

<!-- ═════════════ PHRASE D'INTRODUCTION (mots qui s'allument au défilement) ═════════════ -->
<section class="h-sec">
    <div class="h-wrap">
        <div class="h-frame h-statement">
            <div class="h-mini h-mini--a reveal" aria-hidden="true">
                <small>Nouveau dossier</small>
                <b>INP-2026-0154</b>
                <span class="h-chip h-chip--blue"><i class="fas fa-check"></i> Matricule attribué</span>
            </div>
            <div class="h-mini h-mini--b reveal" aria-hidden="true">
                <small>Bulletin · S1</small>
                <b>14,25 <em>/ 20</em></b>
                <div class="h-mini__bar"><span style="width:71%"></span></div>
            </div>
            <div class="h-mini h-mini--c reveal" aria-hidden="true">
                <i class="fas fa-shield-halved"></i> Connexion vérifiée. Accès selon votre profil.
            </div>
            <div class="h-mini h-mini--d reveal" aria-hidden="true">
                <small>Absences · semaine</small>
                <div class="h-mini__bars"><span style="height:40%"></span><span style="height:70%"></span><span style="height:30%"></span><span style="height:85%"></span><span style="height:55%"></span></div>
            </div>

            <p class="h-scrub" data-scrub>
                Une plateforme pour
                <span class="h-pill-num"><span data-count="<?= $nb_etudiants ?>">0</span></span> étudiants
                <span class="h-ico"><i class="fas fa-user-graduate"></i></span>
                qui suit chaque dossier, chaque note et chaque
                <span class="h-ico h-ico--img"><img src="img/login-fond.jpg" alt=""></span>
                présence à l'INPTIC.
            </p>
            <p class="h-statement__note">Effectif enregistré aujourd'hui dans la plateforme.</p>
        </div>
    </div>
</section>

<!-- ═════════════ MODULES (grille de cartes) ═════════════ -->
<section class="h-sec" id="modules">
    <div class="h-wrap">
        <div class="h-head reveal">
            <span class="h-eyebrow">Fonctionnalités</span>
            <h2>Six modules,<br>une seule plateforme</h2>
        </div>

        <div class="h-bento">
            <?php foreach ($modules as $i => $m): [$lib, $cls] = $etats[$m['etat']]; ?>
            <article class="h-card reveal" style="--d:<?= ($i % 3) * .08 ?>s">
                <div class="h-viz h-viz--<?= $m['id'] ?>" aria-hidden="true">
                    <?php if ($m['id'] === 'inscriptions'): ?>
                        <div class="h-ui">
                            <small>Matricule</small>
                            <div class="h-digits"><span>2</span><span>0</span><span>2</span><span>6</span></div>
                            <div class="h-ui__btns"><span>Annuler</span><span class="is-blue">Valider</span></div>
                        </div>
                    <?php elseif ($m['id'] === 'edt'): ?>
                        <div class="h-ui h-edt">
                            <div class="h-edt__head"><span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span></div>
                            <div class="h-edt__grid">
                                <i style="grid-area:1/1/3/2" class="c1"></i><i style="grid-area:1/3/2/4" class="c2"></i>
                                <i style="grid-area:2/2/4/3" class="c3"></i><i style="grid-area:3/4/5/5" class="c1"></i>
                                <i style="grid-area:1/5/3/6" class="c2"></i><i style="grid-area:4/1/5/3" class="c3"></i>
                            </div>
                        </div>
                    <?php elseif ($m['id'] === 'enseignants'): ?>
                        <div class="h-ui">
                            <div class="h-avatars"><span>AK</span><span>MN</span><span>JO</span><span>+12</span></div>
                            <div class="h-rows"><div><i></i><em></em><u>18 h</u></div><div><i></i><em></em><u>12 h</u></div></div>
                        </div>
                    <?php elseif ($m['id'] === 'notes'): ?>
                        <div class="h-ui">
                            <div class="h-ui__top"><small>Moyenne de classe</small><b>12,8</b></div>
                            <div class="h-bars"><span style="height:45%"></span><span style="height:62%"></span><span style="height:38%"></span><span class="is-blue" style="height:80%"></span><span style="height:58%"></span><span style="height:70%"></span></div>
                        </div>
                    <?php elseif ($m['id'] === 'bulletins'): ?>
                        <div class="h-ui h-doc">
                            <span class="h-doc__pdf">PDF</span>
                            <b>Bulletin S1</b><em></em><em style="width:70%"></em><em style="width:85%"></em>
                            <span class="h-chip h-chip--green"><i class="fas fa-check"></i> Validé</span>
                        </div>
                    <?php else: ?>
                        <div class="h-ui">
                            <label class="h-check is-on"><i class="fas fa-check"></i> Justifiée</label>
                            <label class="h-check"><i></i> Non justifiée</label>
                            <div class="h-toast"><i class="fas fa-triangle-exclamation"></i> Alerte : 15 h atteintes</div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="h-card__body">
                    <div class="h-card__top">
                        <h3><?= $h($m['nom']) ?></h3>
                        <span class="h-status <?= $cls ?>"><?= $lib ?></span>
                    </div>
                    <p><?= $h($m['desc']) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═════════════ PROFILS (liste numérotée) ═════════════ -->
<section class="h-sec" id="profils">
    <div class="h-wrap">
        <div class="h-frame h-frame--pad">
            <div class="h-head h-head--left reveal">
                <span class="h-eyebrow">Profils utilisateurs</span>
                <h2>Chacun voit ce qui le concerne</h2>
                <p>Les droits d'accès dépendent du profil : personne n'accède à plus que ce dont il a besoin.</p>
            </div>
            <ol class="h-list">
                <?php foreach ($profils as $i => [$icon, $nom, $droits]): ?>
                <li class="h-list__row reveal">
                    <span class="h-list__n"><?= sprintf('%02d', $i + 1) ?></span>
                    <span class="h-list__icon"><i class="fas <?= $icon ?>"></i></span>
                    <span class="h-list__title"><?= $h($nom) ?></span>
                    <span class="h-list__chips"><?php foreach ($droits as $d): ?><span><?= $h($d) ?></span><?php endforeach; ?></span>
                    <span class="h-list__arrow"><i class="fas fa-chevron-right"></i></span>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- ═════════════ CHIFFRES CLÉS ═════════════ -->
<section class="h-sec" id="chiffres">
    <div class="h-wrap">
        <div class="h-frame h-metrics">
            <div class="h-ring-badge reveal" aria-hidden="true">
                <svg viewBox="0 0 36 36"><circle cx="18" cy="18" r="15" class="bg"/><circle cx="18" cy="18" r="15" class="fg" style="--p:26"/></svg>
                <small>26 %<br>admis</small>
            </div>
            <span class="h-trophy reveal" aria-hidden="true"><i class="fas fa-trophy"></i></span>

            <h2 class="h-metrics__title reveal">
                Les chiffres clés
                <span class="h-ico h-ico--soft"><i class="fas fa-chart-simple"></i></span>
                <span class="h-muted">de</span> l'INPTIC
            </h2>

            <div class="h-kpis">
                <div class="h-kpi reveal"><b data-count="1149">0</b><span>candidats au concours d'entrée 2026-2027</span></div>
                <div class="h-kpi reveal" style="--d:.08s"><b>~<span data-count="300">0</span></b><span>places au maximum pour la rentrée</span></div>
                <div class="h-kpi reveal" style="--d:.16s"><b>1 sur 4</b><span>candidat admis : une sélection exigeante</span></div>
                <div class="h-kpi reveal" style="--d:.24s"><b><span data-count="5">0</span> Mds</b><span>de FCFA prévus par la convention avec l'ARCEP</span></div>
            </div>
            <p class="h-note">Sources : Gabon Media Time (août 2026), Gabonreview (juin 2026).</p>
        </div>
    </div>
</section>

<!-- ═════════════ SÉCURITÉ & INSTITUT ═════════════ -->
<section class="h-sec" id="securite">
    <div class="h-wrap h-split">
        <div class="h-frame h-frame--pad reveal">
            <span class="h-eyebrow">Sécurité et accès</span>
            <h2 class="h-h2">Des données académiques protégées</h2>
            <ul class="h-checks">
                <li><i class="fas fa-key"></i> Authentification sécurisée</li>
                <li><i class="fas fa-user-lock"></i> Rôles et permissions</li>
                <li><i class="fas fa-cloud-arrow-up"></i> Sauvegarde automatique</li>
                <li><i class="fas fa-list-check"></i> Journal des opérations sensibles</li>
                <li><i class="fas fa-shield-halved"></i> Protection des données académiques</li>
            </ul>
            <div class="h-devices">
                <span><i class="fas fa-laptop"></i> Ordinateur</span>
                <span><i class="fas fa-tablet-screen-button"></i> Tablette</span>
                <span><i class="fas fa-mobile-screen-button"></i> Smartphone</span>
            </div>
        </div>
        <div class="h-frame h-institut reveal" id="institut" style="--d:.1s">
            <div class="h-institut__photo">
                <img src="img/login-fond.jpg" alt="Étudiants de l'INPTIC en salle de cours">
            </div>
            <div class="h-frame--pad">
                <span class="h-eyebrow">L'institut</span>
                <h2 class="h-h2">Le pôle public des métiers du numérique au Gabon</h2>
                <p class="h-p">Établissement public d'enseignement supérieur à Libreville, quartier Gros-Bouquet. L'INPTIC est organisé en départements, chacun dirigé par un chef de département.</p>
                <blockquote class="h-quote">
                    « Nous avons décidé de proposer des formations axées sur les Réseaux et Télécommunications, mais aussi sur le Génie Informatique. »
                    <footer>Landry Badiali, directeur général</footer>
                </blockquote>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ FORMATIONS (liste numérotée dépliable) ═════════════ -->
<section class="h-sec" id="formations">
    <div class="h-wrap">
        <div class="h-head reveal">
            <span class="h-eyebrow">Formations</span>
            <h2>Quatre pôles,<br>une dizaine de parcours</h2>
            <p>Admission sur concours, après un baccalauréat scientifique ou STI.</p>
        </div>
        <div class="h-frame h-acc">
            <?php foreach ($poles as $i => [$icon, $nom, $sous, $parcours, $badge]): ?>
            <details class="h-acc__item reveal" <?= $i === 0 ? 'open' : '' ?>>
                <summary>
                    <span class="h-list__n"><?= sprintf('%02d', $i + 1) ?></span>
                    <span class="h-list__icon"><i class="fas <?= $icon ?>"></i></span>
                    <span class="h-acc__title"><?= $h($nom) ?><small><?= $h($sous) ?></small></span>
                    <span class="h-acc__count"><?= count($parcours) ?> parcours</span>
                    <span class="h-list__arrow"><i class="fas fa-chevron-down"></i></span>
                </summary>
                <div class="h-acc__body">
                    <?php if ($badge): ?><span class="h-chip h-chip--blue"><i class="fas fa-star"></i> <?= $h($badge) ?></span><?php endif; ?>
                    <div class="h-acc__tracks"><?php foreach ($parcours as $p): ?><span><i class="fas fa-check"></i> <?= $h($p) ?></span><?php endforeach; ?></div>
                </div>
            </details>
            <?php endforeach; ?>
        </div>
        <p class="h-note h-note--center">Liste indicative des parcours de licence (Ogooué Éducation). L'offre officielle est publiée par l'institut.</p>
    </div>
</section>

<!-- ═════════════ FAQ ═════════════ -->
<section class="h-sec" id="faq">
    <div class="h-wrap h-faq">
        <div class="h-head h-head--left reveal">
            <span class="h-eyebrow">Questions fréquentes</span>
            <h2>Vous vous posez des questions ?</h2>
            <p>Une autre question ? Consultez le <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener">site officiel de l'INPTIC</a>.</p>
        </div>
        <div class="h-faq__list">
            <details class="reveal" open>
                <summary>Qui peut se connecter à la plateforme ?</summary>
                <div>Le personnel de l'INPTIC disposant d'identifiants fournis par l'administration. Aujourd'hui, le surveillant général et les responsables de filière ; les profils administrateur, responsable de la scolarité, chef de département, enseignant et direction sont prévus.</div>
            </details>
            <details class="reveal">
                <summary>Quels modules sont déjà utilisables ?</summary>
                <div>Le suivi des absences et la gestion des dossiers étudiants. Les autres modules sont prévus : leur état est affiché sur chaque carte de la <a href="#modules">liste des modules</a>.</div>
            </details>
            <details class="reveal">
                <summary>Qui établit les emplois du temps ?</summary>
                <div>Chaque chef de département établit les emplois du temps de son département et ne voit que ses propres classes.</div>
            </details>
            <details class="reveal">
                <summary>Faut-il installer un logiciel ?</summary>
                <div>Non. C'est une application web : un navigateur suffit, sur ordinateur, tablette ou smartphone.</div>
            </details>
            <details class="reveal">
                <summary>Comment intégrer l'INPTIC ?</summary>
                <div>Avec un baccalauréat général scientifique ou un bac STI, puis en réussissant le concours d'entrée. Les dates et frais sont publiés sur le <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener">site officiel</a> et la <a href="https://www.facebook.com/Inptic-Gabon-372666709422771" target="_blank" rel="noopener">page Facebook</a>.</div>
            </details>
        </div>
    </div>
</section>

<!-- ═════════════ APPEL À L'ACTION ═════════════ -->
<section class="h-sec">
    <div class="h-wrap">
        <div class="h-cta reveal">
            <img class="h-blob h-blob--cta" src="img/logo-arobase.png?v=2" alt="" aria-hidden="true">
            <h2>Vous faites partie du personnel de l'INPTIC ?</h2>
            <p>Connectez-vous avec vos identifiants pour accéder à votre espace.</p>
            <a href="login.php" class="h-btn h-btn--white">Se connecter <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
</main>

<!-- ═════════════ PIED DE PAGE ═════════════ -->
<footer class="h-foot">
    <div class="h-wrap h-foot__in">
        <div class="h-foot__brand">
            <img src="img/logo-inptic.png" alt="INPTIC">
            <p>Plateforme de gestion de la scolarité et des notes · Gros-Bouquet, Libreville, Gabon.</p>
        </div>
        <div class="h-foot__links">
            <a href="#modules">Modules</a>
            <a href="#profils">Profils</a>
            <a href="#formations">Formations</a>
            <a href="login.php">Connexion</a>
            <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener">Site officiel <i class="fas fa-arrow-up-right-from-square"></i></a>
        </div>
    </div>
    <div class="h-wrap h-foot__bottom">
        <span>&copy; <?= date('Y') ?> INPTIC</span>
        <span>Informations publiques issues de
            <a href="https://gabonmediatime.com/libreville-ruee-de-plus-de-1-000-bacheliers-vers-les-metiers-du-numerique-a-linptic/" target="_blank" rel="noopener">Gabon Media Time</a>,
            <a href="https://www.gabonreview.com/inptic-arcep-une-convention-pour-former-les-talents-du-numerique-de-demain/" target="_blank" rel="noopener">Gabonreview</a> et
            <a href="https://www.orientation.ogooue-education.com/listing/institut-national-postes-technologies-information-communication/" target="_blank" rel="noopener">Ogooué Éducation</a>.
        </span>
    </div>
</footer>

<button class="h-top" type="button" aria-label="Revenir en haut"><i class="fas fa-arrow-up"></i></button>

<script src="js/accueil.js?v=<?= filemtime(__DIR__ . '/js/accueil.js') ?>"></script>
</body>
</html>
