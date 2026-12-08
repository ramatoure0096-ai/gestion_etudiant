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

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --danger: #ef4444; --edit: #10b981; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        
        .sidebar-wrapper { width: 260px; position: fixed; height: 100vh; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--card); padding: 25px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .stat-label { color: var(--muted); font-size: 0.8rem; text-transform: uppercase; font-weight: bold; }
        .stat-value { display: block; font-size: 2.5rem; font-weight: 800; margin-top: 10px; }

        .alert-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 20px; margin-bottom: 30px; }
        .alert-item { display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #fff5f5; border-radius: 8px; margin-bottom: 8px; border: 1px solid #fee2e2; }
        
        .table-card { background: var(--card); border-radius: 12px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 15px; text-align: left; font-size: 0.75rem; color: var(--muted); text-transform: uppercase; border-bottom: 2px solid var(--border); }
        td { padding: 15px; border-top: 1px solid var(--border); font-size: 0.9rem; color: var(--text); }
        
        .hour-tag { font-family: monospace; font-weight: bold; color: var(--accent); border: 1px solid rgba(14,165,233,0.3); padding: 4px 8px; border-radius: 4px; background: #e0f2fe; }
        .btn-view { color: var(--accent); text-decoration: none; border: 1px solid var(--accent); padding: 5px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: bold; }
        .btn-view:hover { background: var(--accent); color: white; }

        .charts-section { margin-top: 40px; }
        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .chart-card { background: var(--card); border-radius: 12px; padding: 25px; border: 1px solid var(--border); text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .chart-card h3 { margin-top: 0; color: var(--muted); font-size: 0.9rem; text-transform: uppercase; }
        .chart-card canvas { max-height: 280px; }
        .btn-print { background: var(--accent); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; }
        .btn-print:hover { background: #0284c7; }

        h1, h3 { color: var(--text); }

        @media print {
            .sidebar-wrapper { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            body { background: white; color: #1e293b; }
            .stat-card, .chart-card, .table-card, .alert-box { border: 1px solid #ccc; background: white; box-shadow: none; break-inside: avoid; margin-bottom: 15px; padding: 15px; }
            .btn-print, .btn-view, .filter-section, .no-print { display: none !important; }
            .charts-grid { display: flex; flex-wrap: wrap; gap: 15px; }
            .chart-card { flex: 1 1 calc(50% - 15px); page-break-inside: avoid; }
            header { display: none !important; }
            .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
            .print-header h2 { margin: 0; font-size: 1.5rem; text-transform: uppercase; }
            .print-header p { margin: 5px 0 0; color: #64748b; }
        }
        .print-header { display: none; }
    </style>
</head>
<body>
    <div class="sidebar-wrapper">
        <?php include 'includes/barre_laterale.php'; ?>
    </div>

    <main class="main-content">
        <div class="print-header">
            <h2>Rapport Statistique Global</h2>
            <p><?= $titre_dashboard ?></p>
        </div>

        <header style="margin-bottom: 20px;" class="no-print">
            <h1>Dashboard INPTIC</h1>
            <p style="color:#64748b;"><?= $titre_dashboard ?></p>
        </header>

        <?php if ($is_super): ?>
        <form class="filter-section no-print" method="GET" style="margin-bottom: 30px; display: flex; align-items: center;">
            <label for="filiereFilterTop" style="font-weight: bold; margin-right: 15px;">Filtrer le dashboard par filière :</label>
            <select name="filiere" id="filiereFilterTop" onchange="this.form.submit()" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: #fff; min-width: 250px;">
                <option value="">Toutes les filières (Vue globale)</option>
                <?php 
                $toutes_filieres = $pdo->query("SELECT nom FROM filieres ORDER BY nom")->fetchAll(PDO::FETCH_COLUMN);
                foreach($toutes_filieres as $f): 
                ?>
                    <option value="<?= htmlspecialchars($f) ?>" <?= $filiere_filtre === $f ? 'selected' : '' ?>><?= htmlspecialchars($f) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Étudiants</span>
                <span class="stat-value" style="color: var(--accent);"><?= $total_etudiants ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Absences NJ</span>
                <span class="stat-value" style="color: var(--danger);"><?= $nb_nj ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Justifiées</span>
                <span class="stat-value" style="color: var(--edit);"><?= $nb_just ?></span>
            </div>
        </div>

        <?php if ($alertes): ?>
        <div class="alert-box">
            <h2 style="color: var(--danger); font-size: 1.1rem; margin-top: 0; margin-bottom: 20px;">Alertes Critiques (≥ 15h NJ)</h2>
            <?php foreach($alertes as $e): ?>
            <div class="alert-item">
                <div>
                    <div style="font-weight: bold;"><?= htmlspecialchars(strtoupper($e['nom'])) ?> <?= htmlspecialchars($e['prenom']) ?></div>
                    <small style="color:#64748b;"><?= htmlspecialchars($e['filiere']) ?></small>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <span style="color:var(--danger); font-weight:bold;"><?= number_format($e['total_hrs'], 1) ?>h</span>
                    <a href="profil_etudiant.php?id=<?= $e['id'] ?>" class="btn-view">DOSSIER</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <h3 style="margin-bottom: 15px;">Dernières activités</h3>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Étudiant</th>
                        <th>Volume</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dernieres as $d): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($d['date_absence'])) ?></td>
                        <td><b><?= htmlspecialchars($d['nom']) ?></b> <?= htmlspecialchars($d['prenom']) ?></td>
                        <td><span class="hour-tag"><?= $d['heures_absence'] ?>h</span></td>
                        <td>
                            <span style="color: <?= $d['statut'] == 'justifiee' ? 'var(--edit)' : 'var(--danger)' ?>;">
                                <?= ucfirst($d['statut']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Section Graphiques Circulaires -->
        <div class="charts-section">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-chart-pie" style="color:var(--accent);"></i> Statistiques visuelles</h3>
            
            <div class="filter-section" style="margin-bottom: 20px;">
                <label for="classeFilter" style="font-weight: bold; margin-right: 10px;">Filtrer les graphes par classe :</label>
                <select id="classeFilter" style="padding: 8px; border-radius: 6px; border: 1px solid var(--border);">
                    <option value="all">Toutes les classes</option>
                    <?php foreach(array_keys($stats_classe) as $classe): ?>
                        <option value="<?= md5($classe) ?>"><?= htmlspecialchars($classe) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="charts-grid">
                <div class="chart-card">
                    <h3>Absences par filière</h3>
                    <canvas id="filiereChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3>Justifiées vs Non Justifiées (global)</h3>
                    <canvas id="statutChart"></canvas>
                </div>
            </div>
            <div class="charts-grid">
                <?php foreach($stats_classe as $classe => $data): ?>
                <div class="chart-card class-chart" data-class="<?= md5($classe) ?>">
                    <h3><?= htmlspecialchars($classe) ?></h3>
                    <canvas id="classe_<?= md5($classe) ?>"></canvas>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Imprimer les statistiques</button>
        </div>
    </main>

<script>
// Couleurs
const palette = ['#38bdf8','#f87171','#4ade80','#facc15','#a78bfa','#fb923c','#2dd4bf','#e879f9'];

// 1. Graphique par filière
const filiereLabels = <?= json_encode(array_column($stats_filiere, 'filiere')) ?>;
const filiereData = <?= json_encode(array_map('intval', array_column($stats_filiere, 'nb'))) ?>;
new Chart(document.getElementById('filiereChart'), {
    type: 'doughnut',
    data: { labels: filiereLabels, datasets: [{ data: filiereData, backgroundColor: palette }] },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: '#475569' } } } }
});

// 2. Graphique statut global
new Chart(document.getElementById('statutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Justifiées', 'Non Justifiées'],
        datasets: [{ data: [<?= $nb_just ?>, <?= $nb_nj ?>], backgroundColor: ['#4ade80', '#f87171'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: '#475569' } } } }
});

// 3. Graphique par classe
<?php foreach($stats_classe as $classe => $data): ?>
new Chart(document.getElementById('classe_<?= md5($classe) ?>'), {
    type: 'doughnut',
    data: {
        labels: ['Justifiées', 'Non Justifiées'],
        datasets: [{ data: [<?= $data['justifiee'] ?>, <?= $data['non_justifiee'] ?>], backgroundColor: ['#4ade80', '#f87171'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: '#475569' } } } }
});
<?php endforeach; ?>

// Logique de filtrage par classe
document.getElementById('classeFilter').addEventListener('change', function() {
    const selected = this.value;
    const cards = document.querySelectorAll('.class-chart');
    cards.forEach(card => {
        if (selected === 'all' || card.getAttribute('data-class') === selected) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>
</body>
</html>