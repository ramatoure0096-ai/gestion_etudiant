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

$query = "SELECT e.*, c.nom AS nom_classe, f.nom AS nom_filiere
          FROM etudiants e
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
$query .= " ORDER BY f.nom ASC, e.nom ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$etudiants = $stmt->fetchAll();

$db_classes  = $pdo->query("SELECT id, nom FROM classes ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$db_filieres = $is_super ? $pdo->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC) : [];

$filiere_affichee = $is_super ? ($filiere_filter ?: 'Toutes les filières') : $admin_filiere;
$filtres_actifs   = $search !== '' || $classe_filter !== '' || $filiere_filter !== '';

$page_title     = 'Liste des étudiants';
$page_section   = 'Étudiants';
$print_subtitle = 'Filière : ' . $filiere_affichee . ($classe_filter ? ' · Classe : ' . $classe_filter : '');
include __DIR__ . '/includes/header.php';
?>

<div class="page-head">
    <div>
        <span class="eyebrow">Étudiants</span>
        <h1>Liste des étudiants</h1>
        <p><?= e($filiere_affichee) ?> · <?= count($etudiants) ?> étudiant(s)</p>
    </div>
    <div class="page-head__actions">
        <button class="btn btn--ghost" onclick="window.print()"><i class="fas fa-print"></i> Imprimer</button>
        <a href="ajouter_etudiant.php" class="btn btn--primary"><i class="fas fa-user-plus"></i> Inscrire un étudiant</a>
    </div>
</div>

<?php if (($_GET['success'] ?? '') === 'deleted'): ?>
    <div class="alert alert--success no-print"><i class="fas fa-circle-check"></i> L'étudiant et ses absences ont été supprimés.</div>
<?php endif; ?>

<form class="card toolbar" method="GET">
    <div class="input-icon">
        <i class="fas fa-magnifying-glass"></i>
        <input class="input" type="search" name="search" placeholder="Rechercher un nom ou un prénom…" value="<?= e($search) ?>">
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
    <button type="submit" class="btn btn--primary">Filtrer</button>
    <?php if ($filtres_actifs): ?>
        <a href="etudiants.php" class="btn btn--ghost">Effacer</a>
    <?php endif; ?>
</form>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Filière</th>
                    <th>Classe</th>
                    <th class="right col-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($etudiants as $et): ?>
                <tr>
                    <td>
                        <div class="cell-person">
                            <?php if (!empty($et['photo'])): ?>
                                <img src="uploads/<?= e($et['photo']) ?>" alt="" class="avatar">
                            <?php else: ?>
                                <div class="avatar"><?= e(initiales($et['nom'], $et['prenom'])) ?></div>
                            <?php endif; ?>
                            <div>
                                <a href="profil_etudiant.php?id=<?= (int)$et['id'] ?>" class="cell-person__name" style="color:inherit">
                                    <b><?= e($et['nom']) ?></b> <?= e($et['prenom']) ?>
                                </a>
                                <div class="cell-person__meta">#INPTIC-<?= (int)$et['id'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= e($et['nom_filiere'] ?? '—') ?></td>
                    <td><span class="badge badge--info"><?= e($et['nom_classe'] ?? 'Non affecté') ?></span></td>
                    <td class="right col-actions">
                        <div class="actions">
                            <a href="profil_etudiant.php?id=<?= (int)$et['id'] ?>" class="icon-btn" title="Voir le dossier"><i class="fas fa-eye"></i></a>
                            <a href="modifier_etudiant.php?id=<?= (int)$et['id'] ?>" class="icon-btn" title="Modifier"><i class="fas fa-pen"></i></a>
                            <a href="supprimer_etudiant.php?id=<?= (int)$et['id'] ?>" class="icon-btn icon-btn--danger" title="Supprimer"
                               data-confirm="Supprimer <?= e($et['nom'] . ' ' . $et['prenom']) ?> et toutes ses absences ?"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$etudiants): ?>
                <tr><td colspan="4">
                    <div class="empty"><i class="fas fa-user-graduate"></i>
                        <?= $filtres_actifs ? 'Aucun étudiant ne correspond à ces filtres.' : 'Aucun étudiant inscrit pour le moment.' ?>
                    </div>
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
