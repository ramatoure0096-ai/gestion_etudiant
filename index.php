<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INPTIC · Institut National de la Poste, des TIC — Libreville</title>
    <meta name="description" content="INPTIC : établissement public d'enseignement supérieur à Libreville (Gabon), formant aux métiers des réseaux et télécoms, du génie informatique, du digital et de l'audiovisuel.">
    <meta name="theme-color" content="#08074A">
    <link rel="icon" type="image/png" href="img/logo-arobase.png">
    <link rel="apple-touch-icon" href="img/logo-arobase.png">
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
            <a href="#institut">L'institut</a>
            <a href="#formations">Formations</a>
            <a href="#admission">Admission</a>
            <a href="#actualites">Actualités</a>
            <a href="#plateforme">Plateforme</a>
            <a href="login.php" class="btn btn--light btn--sm"><i class="fas fa-lock"></i> Espace administration</a>
        </div>
    </div>
</nav>

<!-- ═════════════ HERO ═════════════ -->
<header class="hero2">
    <div class="aurora" aria-hidden="true"><span class="a1"></span><span class="a2"></span><span class="a3"></span><span class="a4"></span></div>
    <div class="grid-bg" aria-hidden="true"></div>

    <div class="wrap hero2__grid">
        <div>
            <span class="pill reveal"><b>2026-2027</b> 1 149 candidats au concours d'entrée</span>
            <h1 class="reveal" style="--d:.08s">
                Former aux<br>métiers du<br>
                <span class="rotator"><span class="rotator__word" data-words="numérique|réseau|code|web|cloud">numérique</span><span class="caret" aria-hidden="true"></span></span>
            </h1>
            <p class="hero2__lead reveal" style="--d:.16s">
                L'Institut National de la Poste, des Technologies de l'Information et de la Communication
                forme à Libreville les professionnels des réseaux, de l'informatique, du digital et de l'audiovisuel.
            </p>
            <div class="hero2__cta reveal" style="--d:.24s">
                <a href="#formations" class="btn btn--yellow">Découvrir les formations <i class="fas fa-arrow-down"></i></a>
                <a href="#admission" class="btn btn--glass">Comment intégrer l'INPTIC</a>
            </div>
            <div class="hero2__trust reveal" style="--d:.32s">
                <div><b>Public</b>Établissement d'État</div>
                <div><b>4 pôles</b>de formation</div>
                <div><b>Libreville</b>Quartier Gros-Bouquet</div>
            </div>
        </div>

        <div class="stage" aria-hidden="true">
            <div class="stage__ring r1"><i></i></div>
            <div class="stage__ring r2"><i></i></div>
            <div class="stage__at" data-depth="14">@</div>

            <div class="float float--a" data-depth="34">
                <small>Concours 2026-2027</small>
                <b class="big">1 sur 4</b>
                <span style="font-size:.85rem;color:var(--ink-2)">candidats admis</span>
                <div class="bar"><span></span></div>
            </div>
            <div class="float float--b" data-depth="-28">
                <small>Domaines prioritaires</small>
                <div class="chips"><span>IA</span><span>Cybersécurité</span><span>Cloud</span><span>Data</span><span>Réseaux</span></div>
            </div>
            <div class="float float--c" data-depth="22">
                <small>Convention ARCEP · juin 2026</small>
                <b class="big">5 milliards FCFA</b>
                <div class="row"><i class="fas fa-bolt"></i> pour moderniser l'institut</div>
            </div>
        </div>
    </div>

    <a href="#chiffres" class="scroll-hint" aria-label="Défiler"><span></span>Défiler</a>
</header>

<!-- ═════════════ BANDEAU DÉFILANT ═════════════ -->
<div class="marquee" aria-hidden="true">
    <div class="marquee__track">
        <?php $domaines = ['Intelligence artificielle', 'Cybersécurité', 'Réseaux & télécoms', 'Développement logiciel', 'Data', 'Cloud computing', 'Audiovisuel', 'Marketing digital', 'E-commerce', 'Transformation numérique'];
        for ($k = 0; $k < 2; $k++) foreach ($domaines as $d) echo '<span>' . htmlspecialchars($d) . '</span>'; ?>
    </div>
</div>

<!-- ═════════════ CHIFFRES ═════════════ -->
<section class="sec" id="chiffres">
    <div class="wrap">
        <div class="sec__head reveal">
            <span class="eyebrow">En chiffres</span>
            <h2>Une école très demandée</h2>
            <p>Le concours d'entrée 2026-2027 a attiré plus de mille bacheliers pour quelques centaines de places.</p>
        </div>
        <div class="kpis reveal">
            <div class="kpi"><i class="fas fa-user-graduate kpi__icon"></i><div class="kpi__num" data-count="1149">0</div><p>candidats au concours d'entrée 2026-2027</p></div>
            <div class="kpi"><i class="fas fa-chair kpi__icon"></i><div class="kpi__num"><small>~</small><span data-count="300">0</span></div><p>places au maximum pour la rentrée</p></div>
            <div class="kpi"><i class="fas fa-filter kpi__icon"></i><div class="kpi__num">1<small> / </small>4</div><p>candidat admis : une sélection exigeante</p></div>
            <div class="kpi"><i class="fas fa-coins kpi__icon"></i><div class="kpi__num"><span data-count="5">0</span><small> Mds</small></div><p>de FCFA prévus par la convention avec l'ARCEP</p></div>
        </div>
        <p class="kpis__note">Sources : Gabon Media Time (août 2026), Gabonreview (juin 2026).</p>
    </div>
</section>

<!-- ═════════════ L'INSTITUT ═════════════ -->
<section class="sec sec--tint" id="institut">
    <div class="wrap about2">
        <div>
            <span class="eyebrow reveal">L'institut</span>
            <h2 class="reveal" style="font-size:clamp(2.1rem,4vw,3.2rem)">Le pôle public des métiers du numérique au Gabon</h2>
            <p class="reveal">
                L'INPTIC est un établissement public d'enseignement supérieur installé à Libreville.
                Il a été créé en 2010 pour adapter les parcours de formation aux besoins concrets des entreprises du pays.
            </p>
            <p class="reveal">
                Son ambition affichée : devenir une institution de référence au Gabon et en Afrique centrale
                dans le numérique, les télécommunications, l'innovation et les technologies émergentes.
            </p>
            <blockquote class="quote reveal">
                <p>Nous avons décidé de proposer des formations axées sur les Réseaux et Télécommunications, mais aussi sur le Génie Informatique avec deux spécialités : le développement d'applications réparties et la gestion des bases de données.</p>
                <footer>
                    <div class="avatar">LB</div>
                    <div><b>Landry Badiali</b>Directeur général de l'INPTIC · concours 2026</div>
                </footer>
            </blockquote>
        </div>
        <div class="pillars">
            <div class="pillar reveal"><i class="fas fa-tower-broadcast" style="background:var(--brand-50);color:var(--brand)"></i><h3>Réseaux & télécoms</h3><p>Infrastructures, sécurité et systèmes numériques.</p></div>
            <div class="pillar reveal" style="--d:.1s"><i class="fas fa-code" style="background:var(--green-50);color:var(--green)"></i><h3>Génie informatique</h3><p>Applications réparties, bases de données, web.</p></div>
            <div class="pillar reveal" style="--d:.2s"><i class="fas fa-bullhorn" style="background:var(--yellow-50);color:#8A7F00"></i><h3>Digital & commerce</h3><p>Marketing digital, e-commerce, commercialisation.</p></div>
            <div class="pillar reveal" style="--d:.3s"><i class="fas fa-clapperboard" style="background:var(--red-50);color:var(--red)"></i><h3>Audiovisuel</h3><p>Image et son, réalisation, montage.</p></div>
        </div>
    </div>
</section>

<!-- ═════════════ FORMATIONS ═════════════ -->
<section class="sec" id="formations">
    <div class="wrap">
        <div class="sec__head reveal">
            <span class="eyebrow">Formations</span>
            <h2>Quatre pôles, une dizaine de parcours</h2>
            <p>Choisissez un pôle pour voir ses parcours de licence.</p>
        </div>

        <?php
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
             'desc' => 'Vendre, communiquer et piloter des projets à l\'ère du numérique.',
             'badge' => null,
             'parcours' => [['fa-hashtag', 'Communication et marketing digital'], ['fa-cart-shopping', 'E-commerce'], ['fa-handshake', 'Techniques de commercialisation']],
             'metiers' => 'chargé de communication digitale, responsable e-commerce, commercial.'],
            ['id' => 'audio', 'icon' => 'fa-clapperboard', 'nom' => 'Audiovisuel', 'sous' => 'Métiers de l\'audiovisuel',
             'desc' => 'Capter, réaliser et monter des contenus pour la télévision, le web et l\'événementiel.',
             'badge' => null,
             'parcours' => [['fa-headphones', 'Image et son'], ['fa-film', 'Réalisation, production, script'], ['fa-scissors', 'Montage']],
             'metiers' => 'technicien image et son, assistant réalisateur, monteur.'],
        ];
        ?>
        <div class="tabs reveal">
            <div class="tabs__list" role="tablist" aria-label="Pôles de formation">
                <?php foreach ($poles as $n => $p): ?>
                <button class="tab" role="tab" id="tab-<?= $p['id'] ?>" aria-controls="panel-<?= $p['id'] ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" tabindex="<?= $n === 0 ? '0' : '-1' ?>">
                    <i class="fas <?= $p['icon'] ?>"></i>
                    <span><b><?= htmlspecialchars($p['nom']) ?></b><small><?= count($p['parcours']) ?> parcours</small></span>
                </button>
                <?php endforeach; ?>
            </div>
            <div>
                <?php foreach ($poles as $n => $p): ?>
                <div class="panel" role="tabpanel" id="panel-<?= $p['id'] ?>" aria-labelledby="tab-<?= $p['id'] ?>" <?= $n === 0 ? '' : 'hidden' ?>>
                    <div class="panel__top">
                        <div>
                            <span class="eyebrow"><?= htmlspecialchars($p['sous']) ?></span>
                            <h3><?= htmlspecialchars($p['nom']) ?></h3>
                            <p><?= htmlspecialchars($p['desc']) ?></p>
                        </div>
                        <?php if ($p['badge']): ?><span class="panel__badge"><i class="fas fa-star"></i> <?= htmlspecialchars($p['badge']) ?></span><?php endif; ?>
                    </div>
                    <div class="tracks">
                        <?php foreach ($p['parcours'] as $t): ?>
                            <div class="track"><i class="fas <?= $t[0] ?>"></i> <?= htmlspecialchars($t[1]) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="panel__jobs"><b>Exemples de métiers :</b> <?= htmlspecialchars($p['metiers']) ?></div>
                </div>
                <?php endforeach; ?>
                <p class="kpis__note">Liste indicative des parcours de licence (annuaire d'orientation Ogooué Éducation). L'offre officielle est publiée par l'institut.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ ADMISSION ═════════════ -->
<section class="sec sec--dark" id="admission">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Admission</span>
            <h2>Intégrer l'INPTIC en 4 étapes</h2>
            <p>L'entrée se fait sur concours, ouvert aux titulaires d'un baccalauréat scientifique ou technologique.</p>
        </div>
        <div class="steps">
            <div class="step reveal"><div class="step__n"><i class="fas fa-graduation-cap"></i></div><h3>Le baccalauréat</h3><p>Bac général scientifique ou bac STI.</p></div>
            <div class="step reveal" style="--d:.1s"><div class="step__n"><i class="fas fa-file-pen"></i></div><h3>L'inscription</h3><p>Candidature au concours auprès de l'institut, en ligne sur son site officiel.</p></div>
            <div class="step reveal" style="--d:.2s"><div class="step__n"><i class="fas fa-pen-ruler"></i></div><h3>Le concours</h3><p>Épreuves d'entrée. En 2026, elles se sont tenues le samedi 15 août.</p></div>
            <div class="step reveal" style="--d:.3s"><div class="step__n"><i class="fas fa-flag-checkered"></i></div><h3>La rentrée</h3><p>Résultats, puis journées d'intégration des nouveaux étudiants.</p></div>
        </div>
        <div class="req-box">
            <div class="req reveal"><small>Diplôme requis</small><b>Bac S ou STI</b><p>Baccalauréat général scientifique ou sciences et technologies industrielles.</p></div>
            <div class="req reveal" style="--d:.1s"><small>Capacité 2026-2027</small><b>≈ 300 places</b><p>Nombre maximum de nouveaux étudiants annoncé.</p></div>
            <div class="req reveal" style="--d:.2s"><small>Sélectivité</small><b>1 candidat sur 4</b><p>Sur 1 149 candidats présentés au concours.</p></div>
        </div>
    </div>
</section>

<!-- ═════════════ ACTUALITÉS / CHRONOLOGIE ═════════════ -->
<section class="sec" id="actualites">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Actualités</span>
            <h2>Les grandes étapes</h2>
            <p>De la création de l'institut à son nouveau plan de modernisation.</p>
        </div>
        <div class="timeline">
            <div class="timeline__fill" aria-hidden="true"></div>
            <div class="tl reveal">
                <span class="tl__dot"></span>
                <div class="tl__date">2010</div>
                <h3>Création de l'INPTIC</h3>
                <p>L'institut naît pour rapprocher les formations des besoins réels des entreprises gabonaises.</p>
            </div>
            <div class="tl reveal">
                <span class="tl__dot"></span>
                <div class="tl__date">Juin 2026</div>
                <h3>Convention avec l'ARCEP</h3>
                <p>5 milliards de FCFA sur deux ans renouvelables pour les infrastructures, les équipements et la gouvernance, autour de l'IA, de la cybersécurité, du cloud et de la data.</p>
                <a class="tl__src" href="https://www.gabonreview.com/inptic-arcep-une-convention-pour-former-les-talents-du-numerique-de-demain/" target="_blank" rel="noopener">Lire sur Gabonreview <i class="fas fa-arrow-up-right-from-square"></i></a>
            </div>
            <div class="tl reveal">
                <span class="tl__dot"></span>
                <div class="tl__date">15 août 2026</div>
                <h3>Concours d'entrée 2026-2027</h3>
                <p>1 149 bacheliers se présentent pour environ 300 places. Priorité donnée au département Réseaux et Systèmes Numériques.</p>
                <a class="tl__src" href="https://gabonmediatime.com/libreville-ruee-de-plus-de-1-000-bacheliers-vers-les-metiers-du-numerique-a-linptic/" target="_blank" rel="noopener">Lire sur Gabon Media Time <i class="fas fa-arrow-up-right-from-square"></i></a>
            </div>
            <div class="tl reveal">
                <span class="tl__dot"></span>
                <div class="tl__date">Rentrée 2026</div>
                <h3>Une plateforme pour suivre l'assiduité</h3>
                <p>Le suivi des absences passe au numérique : saisie, alertes et statistiques en temps réel pour l'administration.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═════════════ PLATEFORME ═════════════ -->
<section class="sec sec--tint" id="plateforme">
    <div class="wrap platform">
        <div>
            <span class="eyebrow reveal">Plateforme interne</span>
            <h2 class="reveal" style="font-size:clamp(2.1rem,4vw,3rem)">La gestion des absences, en un coup d'œil</h2>
            <p class="reveal" style="color:var(--muted);margin-top:12px">Un outil réservé au personnel administratif pour suivre l'assiduité de chaque filière.</p>
            <div class="platform__list">
                <div class="platform__item reveal"><i class="fas fa-calendar-plus"></i><div><b>Saisie en quelques secondes</b><p>Recherche de l'étudiant par son nom, date, volume horaire, motif.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-triangle-exclamation"></i><div><b>Alertes automatiques</b><p>Les étudiants à 15 heures non justifiées ou plus sont signalés.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-chart-simple"></i><div><b>Statistiques par filière</b><p>Chaque responsable ne voit que ses étudiants ; le surveillant général voit tout.</p></div></div>
                <div class="platform__item reveal"><i class="fas fa-print"></i><div><b>Fiches imprimables</b><p>Fiches d'assiduité et registres prêts à signer.</p></div></div>
            </div>
            <a href="login.php" class="btn btn--primary reveal" style="margin-top:26px;height:50px;padding:0 24px">Accéder à la plateforme <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="reveal" aria-hidden="true">
            <div class="screen">
                <div class="screen__bar"><i></i><i></i><i></i></div>
                <div class="screen__body">
                    <div class="screen__side"><img class="lg" src="img/logo-arobase.png" alt=""><span class="on"></span><span></span><span></span><span style="width:70%"></span><span></span></div>
                    <div class="screen__main">
                        <div class="screen__kpis">
                            <div><b>156</b><small>Étudiants</small></div>
                            <div><b>12</b><small>Non just.</small></div>
                            <div><b>31</b><small>Justifiées</small></div>
                        </div>
                        <div class="screen__chart">
                            <?php foreach ([40, 65, 50, 85, 60, 75, 45, 90, 55] as $j => $h): ?><span style="height:<?= $h ?>%;animation-delay:<?= $j * .07 ?>s"></span><?php endforeach; ?>
                        </div>
                        <div class="screen__rows"><div><i></i><em></em><u></u></div><div><i></i><em></em><u></u></div><div><i></i><em></em><u></u></div></div>
                    </div>
                </div>
            </div>
            <p class="screen__note">Illustration · données fictives</p>
        </div>
    </div>
</section>

<!-- ═════════════ FAQ ═════════════ -->
<section class="sec" id="faq">
    <div class="wrap">
        <div class="sec__head center reveal">
            <span class="eyebrow">Questions fréquentes</span>
            <h2>Vous vous posez des questions ?</h2>
        </div>
        <div class="faq">
            <details class="reveal" open>
                <summary>Quel diplôme faut-il pour candidater ?</summary>
                <div class="ans">Un baccalauréat général scientifique ou un bac STI. L'admission se fait ensuite sur concours d'entrée.</div>
            </details>
            <details class="reveal">
                <summary>Combien d'étudiants sont admis chaque année ?</summary>
                <div class="ans">Pour la rentrée 2026-2027, environ 300 places au maximum ont été annoncées, pour 1 149 candidats présentés : un peu moins d'un candidat sur quatre est admis.</div>
            </details>
            <details class="reveal">
                <summary>Quelles formations sont proposées ?</summary>
                <div class="ans">Quatre pôles : réseaux et télécoms, génie informatique, digital et commerce, audiovisuel. Consultez la <a href="#formations">liste des parcours</a> plus haut.</div>
            </details>
            <details class="reveal">
                <summary>Où se trouve l'institut ?</summary>
                <div class="ans">À Libreville, dans le quartier Gros-Bouquet.</div>
            </details>
            <details class="reveal">
                <summary>Qui peut se connecter à la plateforme de gestion des absences ?</summary>
                <div class="ans">Uniquement le personnel administratif de l'INPTIC : surveillant général et responsables de filière, avec des identifiants fournis par l'administration.</div>
            </details>
            <details class="reveal">
                <summary>Où trouver les informations officielles (dates, frais, contacts) ?</summary>
                <div class="ans">Sur le <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener">site officiel de l'INPTIC</a> et sur sa <a href="https://www.facebook.com/Inptic-Gabon-372666709422771" target="_blank" rel="noopener">page Facebook</a>.</div>
            </details>
        </div>
    </div>
</section>

<!-- ═════════════ APPEL À L'ACTION ═════════════ -->
<section class="wrap">
    <div class="cta2 reveal">
        <div>
            <h2>Vous faites partie de l'équipe administrative ?</h2>
            <p>Connectez-vous pour saisir les absences et suivre l'assiduité de vos étudiants.</p>
        </div>
        <div class="cta2__btns">
            <a href="login.php" class="btn btn--yellow"><i class="fas fa-lock"></i> Espace administration</a>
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
                <p>Institut National de la Poste, des Technologies de l'Information et de la Communication. Établissement public d'enseignement supérieur, Libreville, Gabon.</p>
                <div class="hfoot__social">
                    <a href="https://www.facebook.com/Inptic-Gabon-372666709422771" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.inptic-ga.org/" target="_blank" rel="noopener" aria-label="Site officiel"><i class="fas fa-globe"></i></a>
                </div>
            </div>
            <div>
                <h4>L'institut</h4>
                <ul>
                    <li><a href="#institut">Présentation</a></li>
                    <li><a href="#formations">Formations</a></li>
                    <li><a href="#admission">Admission</a></li>
                    <li><a href="#actualites">Actualités</a></li>
                </ul>
            </div>
            <div>
                <h4>Plateforme</h4>
                <ul>
                    <li><a href="#plateforme">Fonctionnalités</a></li>
                    <li><a href="login.php">Connexion</a></li>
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
            <span>&copy; <?= date('Y') ?> INPTIC · Plateforme de gestion des absences</span>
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
