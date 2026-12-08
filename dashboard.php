<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$filiere_id = get_filiere_id();
$is_super   = est_super_admin();
$filiere_filtre = $_GET['filiere'] ?? '';

$is_super_query = $is_super;
if ($is_super && !empty($filiere_filtre)) {
    $stmt_fil_id = $pdo->prepare("SELECT id FROM filieres WHERE nom = ?");
    $stmt_fil_id->execute([$filiere_filtre]);
    $found_id = $stmt_fil_id->fetchColumn();
    if ($found_id) {
        $filiere_id = $found_id;
        $is_super_query = false; // On agit comme un admin de filière pour filtrer les stats
    }
}

// --- LOGIQUE DE DONNÉES ---
if ($is_super_query) {
    $total_etudiants = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
    $total_absences  = $pdo->query("SELECT COUNT(*) FROM absences")->fetchColumn();
    $titre_dashboard = "Vue générale — INPTIC";
} else {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants WHERE filiere_id = ?");
    $stmt->execute([$filiere_id]);
    $total_etudiants = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM absences a JOIN etudiants e ON a.etudiant_id = e.id WHERE e.filiere_id = ?");
    $stmt->execute([$filiere_id]);
    $total_absences = $stmt->fetchColumn();

    if ($is_super) {
        $titre_dashboard = "Filière : " . htmlspecialchars($filiere_filtre);
    } else {
        $nom_affichage = $_SESSION['admin_filiere_nom'] ?? 'Ma Filière';
        $titre_dashboard = "Filière : " . htmlspecialchars($nom_affichage);
    }
}

// Répartition
$sql_rep = $is_super_query 
    ? "SELECT statut, COUNT(*) AS nb FROM absences GROUP BY statut"
    : "SELECT statut, COUNT(*) AS nb FROM absences a JOIN etudiants e ON a.etudiant_id = e.id WHERE e.filiere_id = ? GROUP BY statut";
$stmt_rep = $pdo->prepare($sql_rep);
$is_super_query ? $stmt_rep->execute() : $stmt_rep->execute([$filiere_id]);
$repartition = $stmt_rep->fetchAll(PDO::FETCH_KEY_PAIR);
$nb_nj = $repartition['non_justifiee'] ?? 0;
$nb_just = $repartition['justifiee'] ?? 0;

// Alertes 15h
$sql_alertes = "SELECT e.id, e.nom, e.prenom, f.nom AS filiere, SUM(a.heures_absence) AS total_hrs
                FROM etudiants e JOIN absences a ON a.etudiant_id = e.id AND a.statut = 'non_justifiee'
                LEFT JOIN filieres f ON e.filiere_id = f.id";
if (!$is_super_query) $sql_alertes .= " WHERE e.filiere_id = :filiere ";
$sql_alertes .= " GROUP BY e.id HAVING total_hrs >= 15 ORDER BY total_hrs DESC";
$stmt_alertes = $pdo->prepare($sql_alertes);
if (!$is_super_query) $stmt_alertes->bindValue(':filiere', $filiere_id);
$stmt_alertes->execute();
$alertes = $stmt_alertes->fetchAll();

// Dernières absences (pour l'affichage du tableau en bas)
$sql_dernieres = "SELECT a.*, e.nom, e.prenom FROM absences a 
                  JOIN etudiants e ON a.etudiant_id = e.id";
if (!$is_super_query) $sql_dernieres .= " WHERE e.filiere_id = :filiere ";
$sql_dernieres .= " ORDER BY a.date_absence DESC LIMIT 5";
$stmt_last = $pdo->prepare($sql_dernieres);
if (!$is_super_query) $stmt_last->bindValue(':filiere', $filiere_id);
$stmt_last->execute();
$dernieres = $stmt_last->fetchAll();

// Stats par filière (pour graphique circulaire)
$sql_fil = $is_super_query
    ? "SELECT f.nom AS filiere, COUNT(*) AS nb FROM absences a JOIN etudiants e ON a.etudiant_id = e.id LEFT JOIN filieres f ON e.filiere_id = f.id GROUP BY f.nom"
    : "SELECT f.nom AS filiere, COUNT(*) AS nb FROM absences a JOIN etudiants e ON a.etudiant_id = e.id LEFT JOIN filieres f ON e.filiere_id = f.id WHERE e.filiere_id = ? GROUP BY f.nom";
$stmt_fil = $pdo->prepare($sql_fil);
$is_super_query ? $stmt_fil->execute() : $stmt_fil->execute([$filiere_id]);
$stats_filiere = $stmt_fil->fetchAll(PDO::FETCH_ASSOC);

// Stats par classe (pour graphique circulaire)
$sql_cls = $is_super_query
    ? "SELECT c.nom AS classe, a.statut, COUNT(*) AS nb FROM absences a JOIN etudiants e ON a.etudiant_id = e.id LEFT JOIN classes c ON e.classe_id = c.id GROUP BY c.nom, a.statut"
    : "SELECT c.nom AS classe, a.statut, COUNT(*) AS nb FROM absences a JOIN etudiants e ON a.etudiant_id = e.id LEFT JOIN classes c ON e.classe_id = c.id WHERE e.filiere_id = ? GROUP BY c.nom, a.statut";
$stmt_cls = $pdo->prepare($sql_cls);
$is_super_query ? $stmt_cls->execute() : $stmt_cls->execute([$filiere_id]);
$raw_classe = $stmt_cls->fetchAll(PDO::FETCH_ASSOC);

$stats_classe = [];
$toutes_les_classes_db = $pdo->query("SELECT nom FROM classes ORDER BY nom")->fetchAll(PDO::FETCH_COLUMN);
foreach ($toutes_les_classes_db as $nom_classe) {
    $stats_classe[$nom_classe] = ['justifiee' => 0, 'non_justifiee' => 0];
}

foreach ($raw_classe as $row) {
    $cl = $row['classe'] ?? 'Indéterminée';
    if (!isset($stats_classe[$cl])) $stats_classe[$cl] = ['justifiee' => 0, 'non_justifiee' => 0];
    if ($row['statut'] === 'justifiee') {
        $stats_classe[$cl]['justifiee'] += $row['nb'];
    } else {
        $stats_classe[$cl]['non_justifiee'] += $row['nb'];
    }
}
?>

<?php
$toutes_filieres = $is_super ? $pdo->query("SELECT nom FROM filieres ORDER BY nom")->fetchAll(PDO::FETCH_COLUMN) : [];
$total_abs_statut = $nb_just + $nb_nj;
$taux_just = $total_abs_statut > 0 ? round($nb_just / $total_abs_statut * 100) : 0;

$page_title     = 'Tableau de bord';
$page_section   = 'Vue d\'ensemble';
$print_title    = 'Rapport statistique';
$print_subtitle = html_entity_decode($titre_dashboard);
$extra_head     = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>';
include __DIR__ . '/includes/header.php';
?>

<div class="page-head">
    <div>
        <span class="eyebrow">Tableau de bord</span>
        <h1><?= $titre_dashboard ?></h1>
        <p>Suivi de l'assiduité en temps réel.</p>
    </div>
    <div class="page-head__actions">
        <?php if ($is_super): ?>
        <form method="GET" class="no-print">
            <select name="filiere" class="select" onchange="this.form.submit()" aria-label="Filtrer par filière" style="min-width:240px">
                <option value="">Toutes les filières</option>
                <?php foreach ($toutes_filieres as $f): ?>
                    <option value="<?= e($f) ?>" <?= $filiere_filtre === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php endif; ?>
        <button class="btn btn--ghost" onclick="window.print()"><i class="fas fa-print"></i> Imprimer</button>
    </div>
</div>

<div class="grid grid--3">
    <div class="card stat stat--brand">
        <span class="stat__label">Étudiants inscrits</span>
        <span class="stat__icon"><i class="fas fa-user-graduate"></i></span>
        <span class="stat__value"><?= (int)$total_etudiants ?></span>
        <div class="stat__hint"><?= (int)$total_absences ?> absence(s) enregistrée(s)</div>
    </div>
    <div class="card stat stat--red">
        <span class="stat__label">Non justifiées</span>
        <span class="stat__icon"><i class="fas fa-circle-exclamation"></i></span>
        <span class="stat__value"><?= (int)$nb_nj ?></span>
        <div class="stat__hint"><?= count($alertes) ?> étudiant(s) au-delà de 15h</div>
    </div>
    <div class="card stat stat--green">
        <span class="stat__label">Justifiées</span>
        <span class="stat__icon"><i class="fas fa-circle-check"></i></span>
        <span class="stat__value"><?= (int)$nb_just ?></span>
        <div class="stat__hint"><?= $taux_just ?> % des absences</div>
    </div>
</div>

<?php if ($alertes): ?>
<div class="card critical section">
    <div class="card__head">
        <h2><i class="fas fa-triangle-exclamation"></i> Alertes critiques</h2>
        <small>15 heures non justifiées ou plus</small>
    </div>
    <ul class="critical-list">
        <?php foreach ($alertes as $al): $pct = min(100, $al['total_hrs'] / 30 * 100); ?>
        <li>
            <div class="avatar" style="background:var(--red-50);color:var(--red)"><?= e(initiales($al['nom'], $al['prenom'])) ?></div>
            <div class="grow">
                <div class="cell-person__name"><b><?= e($al['nom']) ?></b> <?= e($al['prenom']) ?></div>
                <div class="cell-person__meta"><?= e($al['filiere'] ?? 'Sans filière') ?></div>
            </div>
            <div class="meter" title="<?= number_format($al['total_hrs'], 1, ',', '') ?>h sur 30h"><span style="width:<?= $pct ?>%"></span></div>
            <?= heures($al['total_hrs']) ?>
            <a href="profil_etudiant.php?id=<?= (int)$al['id'] ?>" class="btn btn--ghost btn--sm no-print">Voir le dossier</a>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="grid grid--2 section">
    <div class="card chart-card">
        <div class="card__head"><h3>Absences par filière</h3></div>
        <div class="card__body">
            <?php if ($stats_filiere): ?>
                <div class="chart-box"><canvas id="filiereChart"></canvas></div>
            <?php else: ?>
                <div class="empty"><i class="fas fa-chart-pie"></i>Pas encore de données.</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card chart-card">
        <div class="card__head"><h3>Justifiées / non justifiées</h3></div>
        <div class="card__body">
            <?php if ($total_abs_statut): ?>
                <div class="chart-box"><canvas id="statutChart"></canvas></div>
            <?php else: ?>
                <div class="empty"><i class="fas fa-chart-pie"></i>Pas encore de données.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($stats_classe): ?>
<div class="card section">
    <div class="card__head">
        <h3>Absences par classe</h3>
        <small>Nombre d'absences, par statut</small>
    </div>
    <div class="card__body">
        <div class="chart-box chart-box--wide" style="height:<?= max(220, count($stats_classe) * 46 + 60) ?>px"><canvas id="classeChart"></canvas></div>
    </div>
</div>
<?php endif; ?>

<div class="card section">
    <div class="card__head">
        <h3>Dernières absences</h3>
        <a href="absences.php" class="btn btn--ghost btn--sm no-print">Tout le registre <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Date</th><th>Étudiant</th><th>Volume</th><th class="right">Statut</th></tr>
            </thead>
            <tbody>
                <?php foreach ($dernieres as $d): ?>
                <tr>
                    <td class="num"><?= date_fr($d['date_absence']) ?></td>
                    <td>
                        <div class="cell-person">
                            <div class="avatar"><?= e(initiales($d['nom'], $d['prenom'])) ?></div>
                            <div class="cell-person__name"><b><?= e($d['nom']) ?></b> <?= e($d['prenom']) ?></div>
                        </div>
                    </td>
                    <td><?= heures($d['heures_absence']) ?></td>
                    <td class="right"><?= badge_statut($d['statut']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$dernieres): ?>
                <tr><td colspan="4"><div class="empty"><i class="fas fa-inbox"></i>Aucune absence enregistrée.</div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php ob_start(); ?>
<script>
Chart.defaults.font.family = "'Manrope', sans-serif";
Chart.defaults.color = '#6B6B8A';
Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.boxWidth = 8;

const C = { brand:'#1A16CF', green:'#008B44', red:'#D92D20', yellow:'#E3CF00', cyan:'#01A6E8', violet:'#7A78E6', navy:'#0C0A66', teal:'#0E9384' };
const palette = [C.brand, C.green, C.yellow, C.cyan, C.violet, C.navy, C.teal, C.red];
const donut = { cutout: '66%', responsive: true, maintainAspectRatio: true,
                plugins: { legend: { position: 'bottom' } },
                elements: { arc: { borderWidth: 3, borderColor: '#fff' } } };

const elFil = document.getElementById('filiereChart');
if (elFil) new Chart(elFil, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_map(fn($r) => $r['filiere'] ?? 'Sans filière', $stats_filiere)) ?>,
        datasets: [{ data: <?= json_encode(array_map('intval', array_column($stats_filiere, 'nb'))) ?>, backgroundColor: palette }]
    },
    options: donut
});

const elSt = document.getElementById('statutChart');
if (elSt) new Chart(elSt, {
    type: 'doughnut',
    data: { labels: ['Justifiées', 'Non justifiées'],
            datasets: [{ data: [<?= (int)$nb_just ?>, <?= (int)$nb_nj ?>], backgroundColor: [C.green, C.red] }] },
    options: donut
});

const elCl = document.getElementById('classeChart');
if (elCl) new Chart(elCl, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($stats_classe)) ?>,
        datasets: [
            { label: 'Justifiées', data: <?= json_encode(array_column(array_values($stats_classe), 'justifiee')) ?>, backgroundColor: C.green, borderRadius: 4 },
            { label: 'Non justifiées', data: <?= json_encode(array_column(array_values($stats_classe), 'non_justifiee')) ?>, backgroundColor: C.red, borderRadius: 4 }
        ]
    },
    options: {
        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'top', align: 'end' } },
        scales: {
            x: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#EFEFF6' }, border: { display: false } },
            y: { stacked: true, grid: { display: false }, border: { display: false } }
        },
        datasets: { bar: { barThickness: 18 } }
    }
});
</script>
<?php $extra_scripts = ob_get_clean(); include __DIR__ . '/includes/footer.php'; ?>
