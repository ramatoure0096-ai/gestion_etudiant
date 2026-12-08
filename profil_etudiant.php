<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: etudiants.php'); exit(); }

$stmt = $pdo->prepare("
    SELECT e.*, c.nom AS nom_classe, f.nom AS nom_filiere
    FROM etudiants e
    LEFT JOIN classes c ON e.classe_id = c.id
    LEFT JOIN filieres f ON e.filiere_id = f.id
    WHERE e.id = ?
");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();
if (!$etudiant) { header('Location: etudiants.php'); exit(); }

// Statistiques (une seule requête, paramétrée)
$stmt_s = $pdo->prepare("
    SELECT COUNT(*)                                                   AS total_abs,
           COALESCE(SUM(heures_absence), 0)                           AS total_heures,
           COALESCE(SUM(statut = 'justifiee'), 0)                     AS abs_justifiees,
           COALESCE(SUM(statut = 'non_justifiee'), 0)                 AS abs_non_justifiees,
           COALESCE(SUM(CASE WHEN statut = 'non_justifiee' THEN heures_absence END), 0) AS heures_nj
    FROM absences WHERE etudiant_id = ?
");
$stmt_s->execute([$id]);
$s = $stmt_s->fetch();

$total_abs          = (int)$s['total_abs'];
$total_heures       = (float)$s['total_heures'];
$abs_justifiees     = (int)$s['abs_justifiees'];
$abs_non_justifiees = (int)$s['abs_non_justifiees'];
$heures_nj          = (float)$s['heures_nj'];

// Taux de présence indicatif (base de 100 h de cours, comme avant)
$taux_presence = max(0, 100 - $total_heures);

$stmt_hist = $pdo->prepare("SELECT * FROM absences WHERE etudiant_id = ? ORDER BY date_absence DESC");
$stmt_hist->execute([$id]);
$historique = $stmt_hist->fetchAll();

$nom_complet    = mb_strtoupper($etudiant['nom']) . ' ' . $etudiant['prenom'];
$page_title     = 'Dossier étudiant';
$page_section   = 'Étudiants';
$print_title    = 'Fiche d\'assiduité';
$print_subtitle = $nom_complet;
include __DIR__ . '/includes/header.php';
?>

<a href="etudiants.php" class="back-link"><i class="fas fa-arrow-left"></i> Liste des étudiants</a>

<?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert--success no-print"><i class="fas fa-circle-check"></i> Le dossier a été mis à jour.</div>
<?php endif; ?>

<div class="card profile-hero">
    <?php if (!empty($etudiant['photo'])): ?>
        <img src="uploads/<?= e($etudiant['photo']) ?>" alt="" class="avatar avatar--lg">
    <?php else: ?>
        <div class="avatar avatar--lg"><?= e(initiales($etudiant['nom'], $etudiant['prenom'])) ?></div>
    <?php endif; ?>
    <div>
        <h1><?= e($nom_complet) ?></h1>
        <div class="profile-hero__meta">
            <span class="badge badge--plain"><i class="fas fa-graduation-cap"></i>&nbsp;<?= e($etudiant['nom_filiere'] ?? 'Sans filière') ?></span>
            <span class="badge badge--info"><i class="fas fa-layer-group"></i>&nbsp;<?= e($etudiant['nom_classe'] ?? 'Non affecté') ?></span>
            <?php if ($heures_nj >= 15): ?>
                <span class="badge badge--nj">Alerte : <?= number_format($heures_nj, 1, ',', '') ?>h non justifiées</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="profile-hero__id">
        Matricule
        <b>#INPTIC-<?= $id ?></b>
        <div class="page-head__actions" style="margin-top:12px; justify-content:flex-end">
            <a href="modifier_etudiant.php?id=<?= $id ?>" class="btn btn--ghost btn--sm"><i class="fas fa-pen"></i> Modifier</a>
            <button class="btn btn--primary btn--sm" onclick="window.print()"><i class="fas fa-print"></i> Imprimer la fiche</button>
        </div>
    </div>
</div>

<div class="grid grid--auto section" style="grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));">
    <div class="card stat stat--compact stat--brand">
        <span class="stat__label">Absences</span>
        <span class="stat__value"><?= $total_abs ?></span>
    </div>
    <div class="card stat stat--compact stat--yellow">
        <span class="stat__label">Heures manquées</span>
        <span class="stat__value"><?= rtrim(rtrim(number_format($total_heures, 1, ',', ''), '0'), ',') ?><small>h</small></span>
    </div>
    <div class="card stat stat--compact stat--red">
        <span class="stat__label">Non justifiées</span>
        <span class="stat__value"><?= $abs_non_justifiees ?></span>
    </div>
    <div class="card stat stat--compact stat--green">
        <span class="stat__label">Justifiées</span>
        <span class="stat__value"><?= $abs_justifiees ?></span>
    </div>
    <div class="card stat stat--compact">
        <span class="stat__label">Présence</span>
        <span class="stat__value"><?= rtrim(rtrim(number_format($taux_presence, 1, ',', ''), '0'), ',') ?><small>%</small></span>
        <div class="stat__hint">Base de 100h de cours</div>
    </div>
</div>

<div class="card section">
    <div class="card__head">
        <h3>Historique des absences</h3>
        <a href="marquer_absences.php" class="btn btn--ghost btn--sm no-print"><i class="fas fa-plus"></i> Saisir une absence</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Date</th><th>Volume</th><th>Motif</th><th>Statut</th><th class="right col-actions"></th></tr>
            </thead>
            <tbody>
            <?php foreach ($historique as $row): ?>
                <tr>
                    <td class="num"><?= date_fr($row['date_absence']) ?></td>
                    <td><?= heures($row['heures_absence']) ?></td>
                    <td style="color:var(--ink-2)"><?= e($row['motif'] ?: '—') ?></td>
                    <td><?= badge_statut($row['statut']) ?></td>
                    <td class="right col-actions">
                        <a href="modifier_absence.php?id=<?= (int)$row['id'] ?>" class="icon-btn" title="Modifier"><i class="fas fa-pen"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$historique): ?>
                <tr><td colspan="5"><div class="empty"><i class="fas fa-circle-check" style="color:var(--green)"></i>Aucune absence. Assiduité parfaite.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="print-only" style="margin-top:48px; text-align:right">
    <p>Fait à Libreville, le <?= date('d/m/Y') ?></p>
    <p style="font-weight:700; margin-top:50px">Le Surveillant Général</p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
