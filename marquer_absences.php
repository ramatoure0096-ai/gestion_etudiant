<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$admin_role       = $_SESSION['admin_role'] ?? '';
$admin_filiere_id = $_SESSION['admin_filiere_id'] ?? null;
$alerte           = null;

$etudiants         = [];
$etudiants_groupes = [];

// --- Enregistrement ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statut = ($_POST['statut'] ?? '') === 'justifiee' ? 'justifiee' : 'non_justifiee';
    $stmt = $pdo->prepare("INSERT INTO absences (etudiant_id, date_absence, heures_absence, motif, statut) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['etudiant_id'],
        $_POST['date_absence'],
        (int)$_POST['heures_absence'],
        trim($_POST['motif'] ?? ''),
        $statut,
    ]);
    $stmt_n = $pdo->prepare("SELECT id, nom, prenom FROM etudiants WHERE id = ?");
    $stmt_n->execute([$_POST['etudiant_id']]);
    $alerte = $stmt_n->fetch();
}

// --- Étudiants proposés ---
if ($admin_role !== 'super_admin' && $admin_filiere_id) {
    $stmt = $pdo->prepare("SELECT id, nom, prenom FROM etudiants WHERE filiere_id = ? ORDER BY nom ASC");
    $stmt->execute([$admin_filiere_id]);
    $etudiants = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT f.nom AS nom_filiere, e.id, e.nom, e.prenom
                         FROM etudiants e
                         LEFT JOIN filieres f ON e.filiere_id = f.id
                         ORDER BY f.nom ASC, e.nom ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $etudiants_groupes[$row['nom_filiere'] ?? 'Sans filière'][] = $row;
    }
}

$page_title   = 'Saisir une absence';
$page_section = 'Absences';
$extra_head   = '<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">';
include __DIR__ . '/includes/header.php';
?>

<div class="narrow">
    <div class="page-head">
        <div>
            <span class="eyebrow">Absences</span>
            <h1>Saisir une absence</h1>
            <p>Recherchez l'étudiant par son nom, puis indiquez la date et le volume horaire.</p>
        </div>
    </div>

    <?php if ($alerte): ?>
        <div class="alert alert--success">
            <i class="fas fa-circle-check"></i>
            <div>
                Absence enregistrée pour <b><?= e(mb_strtoupper($alerte['nom']) . ' ' . $alerte['prenom']) ?></b>.
                &nbsp;<a href="profil_etudiant.php?id=<?= (int)$alerte['id'] ?>">Voir son dossier</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card__body">
            <form method="POST" class="form-grid">
                <div class="field">
                    <label for="etudiant_id">Étudiant <span class="req">*</span></label>
                    <select name="etudiant_id" id="etudiant_id" class="select js-search-etudiant" required>
                        <option value=""></option>
                        <?php if ($etudiants_groupes): ?>
                            <?php foreach ($etudiants_groupes as $filiere => $liste): ?>
                                <optgroup label="<?= e($filiere) ?>">
                                    <?php foreach ($liste as $et): ?>
                                        <option value="<?= (int)$et['id'] ?>"><?= e(mb_strtoupper($et['nom']) . ' ' . $et['prenom']) ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php foreach ($etudiants as $et): ?>
                                <option value="<?= (int)$et['id'] ?>"><?= e(mb_strtoupper($et['nom']) . ' ' . $et['prenom']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="date_absence">Date <span class="req">*</span></label>
                        <input class="input" type="date" id="date_absence" name="date_absence" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="field">
                        <label for="heures_absence">Volume horaire <span class="req">*</span></label>
                        <input class="input" type="number" id="heures_absence" name="heures_absence" min="1" max="8" value="2" required>
                        <div class="field__hint">Entre 1 et 8 heures</div>
                    </div>
                </div>

                <div class="field">
                    <label for="motif">Motif</label>
                    <input class="input" type="text" id="motif" name="motif" placeholder="Maladie, retard, raison familiale… (facultatif)">
                </div>

                <div class="field">
                    <label>Statut</label>
                    <div class="segmented">
                        <input type="radio" name="statut" id="st-nj" value="non_justifiee" class="seg-nj" checked>
                        <label for="st-nj"><i class="fas fa-circle-exclamation"></i> Non justifiée</label>
                        <input type="radio" name="statut" id="st-j" value="justifiee" class="seg-j">
                        <label for="st-j"><i class="fas fa-circle-check"></i> Justifiée</label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary"><i class="fas fa-check"></i> Enregistrer l'absence</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        $('.js-search-etudiant').select2({
            placeholder: 'Tapez un nom…',
            width: '100%',
            language: { noResults: function () { return 'Aucun étudiant trouvé'; } }
        });
    });
</script>
<?php $extra_scripts = ob_get_clean(); include __DIR__ . '/includes/footer.php'; ?>
