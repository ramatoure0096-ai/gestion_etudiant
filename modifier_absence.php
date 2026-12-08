<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$absence_id = (int)($_GET['id'] ?? 0);
if (!$absence_id) { header('Location: absences.php'); exit(); }

$stmt = $pdo->prepare("
    SELECT a.*, e.nom, e.prenom
    FROM absences a
    JOIN etudiants e ON a.etudiant_id = e.id
    WHERE a.id = ?
");
$stmt->execute([$absence_id]);
$absence = $stmt->fetch();
if (!$absence) { header('Location: absences.php'); exit(); }

$alerte = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_abs = $_POST['date_absence'];
    $heures   = (int)$_POST['heures_absence'];
    $motif    = trim($_POST['motif'] ?? '');
    $statut   = ($_POST['statut'] ?? '') === 'justifiee' ? 'justifiee' : 'non_justifiee';

    $update = $pdo->prepare("UPDATE absences SET date_absence = ?, heures_absence = ?, motif = ?, statut = ? WHERE id = ?");
    if ($update->execute([$date_abs, $heures, $motif, $statut, $absence_id])) {
        $alerte = ['type' => 'success', 'texte' => 'Modification enregistrée.'];
        $absence = array_merge($absence, [
            'date_absence' => $date_abs, 'heures_absence' => $heures, 'motif' => $motif, 'statut' => $statut,
        ]);
    } else {
        $alerte = ['type' => 'error', 'texte' => 'Erreur lors de la mise à jour.'];
    }
}

$page_title   = 'Modifier une absence';
$page_section = 'Absences';
include __DIR__ . '/includes/header.php';
?>

<div class="narrow">
    <a href="absences.php" class="back-link"><i class="fas fa-arrow-left"></i> Registre des absences</a>

    <div class="page-head">
        <div>
            <span class="eyebrow">Absences</span>
            <h1>Modifier une absence</h1>
        </div>
    </div>

    <?php if ($alerte): ?>
        <div class="alert alert--<?= $alerte['type'] ?>">
            <i class="fas <?= $alerte['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= e($alerte['texte']) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card__body">
            <a href="profil_etudiant.php?id=<?= (int)$absence['etudiant_id'] ?>" class="subject" style="color:inherit">
                <div class="avatar" style="background:#fff"><?= e(initiales($absence['nom'], $absence['prenom'])) ?></div>
                <div>
                    <div><b><?= e($absence['nom']) ?></b> <?= e($absence['prenom']) ?></div>
                    <div class="cell-person__meta">#INPTIC-<?= (int)$absence['etudiant_id'] ?> · voir le dossier</div>
                </div>
            </a>

            <form method="POST" class="form-grid">
                <div class="form-row">
                    <div class="field">
                        <label for="date_absence">Date</label>
                        <input class="input" type="date" id="date_absence" name="date_absence" value="<?= e($absence['date_absence']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="heures_absence">Volume horaire</label>
                        <input class="input" type="number" id="heures_absence" name="heures_absence" value="<?= e($absence['heures_absence']) ?>" min="1" max="8" required>
                    </div>
                </div>

                <div class="field">
                    <label for="motif">Motif</label>
                    <input class="input" type="text" id="motif" name="motif" value="<?= e($absence['motif']) ?>" placeholder="Maladie, retard…">
                </div>

                <div class="field">
                    <label>Statut</label>
                    <div class="segmented">
                        <input type="radio" name="statut" id="st-nj" value="non_justifiee" class="seg-nj" <?= $absence['statut'] !== 'justifiee' ? 'checked' : '' ?>>
                        <label for="st-nj"><i class="fas fa-circle-exclamation"></i> Non justifiée</label>
                        <input type="radio" name="statut" id="st-j" value="justifiee" class="seg-j" <?= $absence['statut'] === 'justifiee' ? 'checked' : '' ?>>
                        <label for="st-j"><i class="fas fa-circle-check"></i> Justifiée</label>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="supprimer_absence.php?id=<?= $absence_id ?>" class="btn btn--danger" data-confirm="Supprimer définitivement cette absence ?"><i class="fas fa-trash"></i></a>
                    <a href="absences.php" class="btn btn--ghost">Annuler</a>
                    <button type="submit" class="btn btn--primary"><i class="fas fa-check"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
