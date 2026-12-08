<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$admin_role    = $_SESSION['admin_role'] ?? '';
$admin_filiere = $_SESSION['admin_filiere_nom'] ?? '';
$is_super      = $admin_role === 'super_admin';

$search         = trim($_GET['search'] ?? '');
$classe_filter  = $_GET['classe'] ?? '';
$filiere_filter = $_GET['filiere'] ?? '';
$statut_filter  = $_GET['statut'] ?? '';

$query = "SELECT a.*, e.nom, e.prenom, c.nom AS nom_classe, f.nom AS nom_filiere
          FROM absences a
          JOIN etudiants e ON a.etudiant_id = e.id
          LEFT JOIN classes c ON e.classe_id = c.id
          LEFT JOIN filieres f ON e.filiere_id = f.id
          WHERE 1=1";
$params = [];

if (!$is_super) {
    $query .= " AND f.nom = :admin_filiere";
    $params[':admin_filiere'] = $admin_filiere;
}
if ($search !== '') {
    $query .= " AND (e.nom LIKE :search OR e.prenom LIKE :search)";
    $params[':search'] = "%$search%";
}
if ($classe_filter !== '') {
    $query .= " AND c.nom = :classe";
    $params[':classe'] = $classe_filter;
}
if ($is_super && $filiere_filter !== '') {
    $query .= " AND f.nom = :filiere";
    $params[':filiere'] = $filiere_filter;
}
if (in_array($statut_filter, ['justifiee', 'non_justifiee'], true)) {
    $query .= " AND a.statut = :statut";
    $params[':statut'] = $statut_filter;
}
$query .= " ORDER BY a.date_absence DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$absences = $stmt->fetchAll();

$db_classes  = $pdo->query("SELECT id, nom FROM classes ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$db_filieres = $is_super ? $pdo->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC) : [];

$total_heures   = array_sum(array_column($absences, 'heures_absence'));
$filtres_actifs = $search !== '' || $classe_filter !== '' || $filiere_filter !== '' || $statut_filter !== '';
$perimetre      = $is_super ? ($filiere_filter ?: 'Toutes les filières') : $admin_filiere;

$page_title     = 'Registre des absences';
$page_section   = 'Absences';
$print_subtitle = $perimetre . ($classe_filter ? ' · Classe : ' . $classe_filter : '');
include __DIR__ . '/includes/header.php';
?>

<div class="page-head">
    <div>
        <span class="eyebrow">Absences</span>
        <h1>Registre des absences</h1>
        <p><?= e($perimetre) ?> · <?= count($absences) ?> absence(s) · <?= rtrim(rtrim(number_format($total_heures, 1, ',', ''), '0'), ',') ?>h au total</p>
    </div>
    <div class="page-head__actions">
        <button class="btn btn--ghost" onclick="window.print()"><i class="fas fa-print"></i> Imprimer</button>
        <a href="marquer_absences.php" class="btn btn--primary"><i class="fas fa-calendar-plus"></i> Saisir une absence</a>
    </div>
</div>

<?php if (!empty($_GET['deleted'])): ?>
    <div class="alert alert--success no-print"><i class="fas fa-circle-check"></i> L'absence a été supprimée.</div>
<?php endif; ?>

<form class="card toolbar" method="GET">
    <div class="input-icon">
        <i class="fas fa-magnifying-glass"></i>
        <input class="input" type="search" name="search" placeholder="Rechercher un étudiant…" value="<?= e($search) ?>">
    </div>
    <?php if ($is_super): ?>
    <select class="select" name="filiere" aria-label="Filière">
        <option value="">Toutes les filières</option>
        <?php foreach ($db_filieres as $f): ?>
            <option value="<?= e($f['nom']) ?>" <?= $filiere_filter === $f['nom'] ? 'selected' : '' ?>><?= e($f['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>
    <select class="select" name="classe" aria-label="Classe">
        <option value="">Toutes les classes</option>
        <?php foreach ($db_classes as $c): ?>
            <option value="<?= e($c['nom']) ?>" <?= $classe_filter === $c['nom'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="select" name="statut" aria-label="Statut">
        <option value="">Tous les statuts</option>
        <option value="non_justifiee" <?= $statut_filter === 'non_justifiee' ? 'selected' : '' ?>>Non justifiées</option>
        <option value="justifiee" <?= $statut_filter === 'justifiee' ? 'selected' : '' ?>>Justifiées</option>
    </select>
    <button type="submit" class="btn btn--primary">Filtrer</button>
    <?php if ($filtres_actifs): ?>
        <a href="absences.php" class="btn btn--ghost">Effacer</a>
    <?php endif; ?>
</form>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Étudiant</th>
                    <th>Filière · Classe</th>
                    <th>Volume</th>
                    <th>Statut</th>
                    <th class="right col-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($absences as $a): ?>
                <tr>
                    <td class="num"><?= date_fr($a['date_absence']) ?></td>
                    <td>
                        <a href="profil_etudiant.php?id=<?= (int)$a['etudiant_id'] ?>" class="cell-person" style="color:inherit">
                            <div class="avatar"><?= e(initiales($a['nom'], $a['prenom'])) ?></div>
                            <div>
                                <div class="cell-person__name"><b><?= e($a['nom']) ?></b> <?= e($a['prenom']) ?></div>
                                <?php if (!empty($a['motif'])): ?><div class="cell-person__meta"><?= e($a['motif']) ?></div><?php endif; ?>
                            </div>
                        </a>
                    </td>
                    <td>
                        <?= e($a['nom_filiere'] ?? '—') ?>
                        <div class="cell-person__meta"><?= e($a['nom_classe'] ?? 'Non affecté') ?></div>
                    </td>
                    <td><?= heures($a['heures_absence']) ?></td>
                    <td><?= badge_statut($a['statut']) ?></td>
                    <td class="right col-actions">
                        <div class="actions">
                            <a href="modifier_absence.php?id=<?= (int)$a['id'] ?>" class="icon-btn" title="Modifier"><i class="fas fa-pen"></i></a>
                            <a href="supprimer_absence.php?id=<?= (int)$a['id'] ?>" class="icon-btn icon-btn--danger" title="Supprimer"
                               data-confirm="Supprimer cette absence du <?= date_fr($a['date_absence']) ?> ?"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$absences): ?>
                <tr><td colspan="6">
                    <div class="empty"><i class="fas fa-clipboard-list"></i>
                        <?= $filtres_actifs ? 'Aucune absence ne correspond à ces filtres.' : 'Aucune absence enregistrée.' ?>
                    </div>
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
