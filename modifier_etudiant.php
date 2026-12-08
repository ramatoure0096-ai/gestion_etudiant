<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$id         = (int)($_GET['id'] ?? 0);
$admin_role = $_SESSION['admin_role'] ?? '';

// --- Mise à jour ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom'] ?? '');
    $prenom     = trim($_POST['prenom'] ?? '');
    $classe_id  = !empty($_POST['classe_id']) ? $_POST['classe_id'] : null;
    // Le super admin peut changer la filière ; sinon on garde celle d'origine (champ caché)
    $filiere_id = ($admin_role === 'super_admin' && !empty($_POST['filiere_id_display']))
        ? $_POST['filiere_id_display']
        : $_POST['filiere_id'];

    $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, prenom=?, classe_id=?, filiere_id=? WHERE id=?");
    $stmt->execute([$nom, $prenom, $classe_id, $filiere_id, $id]);

    header('Location: profil_etudiant.php?id=' . $id . '&updated=1');
    exit();
}

// --- Données actuelles ---
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id=?");
$stmt->execute([$id]);
$et = $stmt->fetch();
if (!$et) { header('Location: etudiants.php'); exit(); }

$classes  = $pdo->query("SELECT * FROM classes ORDER BY nom ASC")->fetchAll();
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY nom ASC")->fetchAll();
$verrou   = $admin_role !== 'super_admin';

$page_title   = 'Modifier un étudiant';
$page_section = 'Étudiants';
include __DIR__ . '/includes/header.php';
?>

<div class="narrow">
    <a href="profil_etudiant.php?id=<?= $id ?>" class="back-link"><i class="fas fa-arrow-left"></i> Retour au dossier</a>

    <div class="page-head">
        <div>
            <span class="eyebrow">Étudiants · #INPTIC-<?= $id ?></span>
            <h1>Modifier le dossier</h1>
            <p><b style="text-transform:uppercase"><?= e($et['nom']) ?></b> <?= e($et['prenom']) ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card__body">
            <form method="POST" class="form-grid">
                <div class="form-row">
                    <div class="field">
                        <label for="nom">Nom <span class="req">*</span></label>
                        <input class="input" type="text" id="nom" name="nom" value="<?= e($et['nom']) ?>" required style="text-transform:uppercase">
                    </div>
                    <div class="field">
                        <label for="prenom">Prénom</label>
                        <input class="input" type="text" id="prenom" name="prenom" value="<?= e($et['prenom']) ?>">
                    </div>
                </div>

                <div class="field">
                    <label for="classe_id">Classe</label>
                    <select class="select" id="classe_id" name="classe_id">
                        <option value="">Pas encore affecté</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $et['classe_id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="filiere">Filière</label>
                    <select class="select" id="filiere" name="filiere_id_display" <?= $verrou ? 'disabled' : '' ?>>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?= (int)$f['id'] ?>" <?= $f['id'] == $et['filiere_id'] ? 'selected' : '' ?>><?= e($f['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="filiere_id" value="<?= e($et['filiere_id']) ?>">
                    <?php if ($verrou): ?>
                        <div class="field__hint"><i class="fas fa-lock"></i> Seul le surveillant général peut changer la filière.</div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <a href="profil_etudiant.php?id=<?= $id ?>" class="btn btn--ghost">Annuler</a>
                    <button type="submit" class="btn btn--primary"><i class="fas fa-check"></i> Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
