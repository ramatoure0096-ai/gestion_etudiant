<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

// Rôle et filière de l'admin connecté, relus depuis la base
$admin_id = $_SESSION['admin_id'] ?? 0;
$stmt_admin = $pdo->prepare("SELECT role, filiere FROM admins WHERE id = ?");
$stmt_admin->execute([$admin_id]);
$current_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

$role              = $current_admin['role'] ?? '';
$filiere_nom_admin = $current_admin['filiere'] ?? '';
$alerte            = null; // ['type' => success|error|warning, 'texte' => ...]

// Filière imposée pour un admin de filière
$filiere_id_force = null;
if ($role !== 'super_admin' && !empty($filiere_nom_admin)) {
    $stmt_f = $pdo->prepare("SELECT id FROM filieres WHERE nom = ?");
    $stmt_f->execute([$filiere_nom_admin]);
    $filiere_id_force = $stmt_f->fetchColumn();
}

$filieres_toutes = $pdo->query("SELECT * FROM filieres ORDER BY nom ASC")->fetchAll();
$classes         = $pdo->query("SELECT * FROM classes ORDER BY nom ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $classe_id = !empty($_POST['classe_id']) ? $_POST['classe_id'] : null;
    $filiere_a_inserer = ($role === 'super_admin') ? ($_POST['filiere_id'] ?? null) : $filiere_id_force;

    if ($nom !== '' && $filiere_a_inserer) {
        try {
            $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, filiere_id, classe_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $filiere_a_inserer, $classe_id]);
            $alerte = ['type' => 'success', 'texte' => mb_strtoupper($nom) . ' ' . $prenom . ' a bien été inscrit(e).', 'id' => $pdo->lastInsertId()];
        } catch (PDOException $ex) {
            $alerte = ['type' => 'error', 'texte' => 'Erreur de base de données : ' . $ex->getMessage()];
        }
    } else {
        $alerte = ['type' => 'warning', 'texte' => $nom === ''
            ? 'Le nom est obligatoire.'
            : 'Filière « ' . $filiere_nom_admin . ' » introuvable : contactez le surveillant général.'];
    }
}

$page_title   = 'Inscrire un étudiant';
$page_section = 'Étudiants';
include __DIR__ . '/includes/header.php';
?>

<div class="narrow">
    <a href="etudiants.php" class="back-link"><i class="fas fa-arrow-left"></i> Liste des étudiants</a>

    <div class="page-head">
        <div>
            <span class="eyebrow">Étudiants</span>
            <h1>Inscrire un étudiant</h1>
            <p>L'étudiant apparaîtra immédiatement dans la liste et dans la saisie des absences.</p>
        </div>
    </div>

    <?php if ($alerte): ?>
        <div class="alert alert--<?= $alerte['type'] ?>">
            <i class="fas <?= $alerte['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <div>
                <?= e($alerte['texte']) ?>
                <?php if (!empty($alerte['id'])): ?>
                    &nbsp;<a href="profil_etudiant.php?id=<?= (int)$alerte['id'] ?>">Voir son dossier</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card__body">
            <form method="POST" class="form-grid">
                <div class="form-row">
                    <div class="field">
                        <label for="nom">Nom <span class="req">*</span></label>
                        <input class="input" type="text" id="nom" name="nom" required placeholder="NDONG" autofocus style="text-transform:uppercase">
                    </div>
                    <div class="field">
                        <label for="prenom">Prénom</label>
                        <input class="input" type="text" id="prenom" name="prenom" placeholder="Jean">
                    </div>
                </div>

                <div class="field">
                    <label for="filiere_id">Filière <span class="req">*</span></label>
                    <?php if ($role === 'super_admin'): ?>
                        <select class="select" id="filiere_id" name="filiere_id" required>
                            <option value="">Choisir la filière</option>
                            <?php foreach ($filieres_toutes as $f): ?>
                                <option value="<?= (int)$f['id'] ?>"><?= e($f['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input class="input" type="text" id="filiere_id" value="<?= e($filiere_nom_admin) ?>" readonly>
                        <input type="hidden" name="filiere_id" value="<?= e($filiere_id_force) ?>">
                        <div class="field__hint"><i class="fas fa-lock"></i> Vous ne pouvez inscrire que des étudiants de votre filière.</div>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="classe_id">Classe</label>
                    <select class="select" id="classe_id" name="classe_id">
                        <option value="">Pas encore affecté</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <a href="etudiants.php" class="btn btn--ghost">Annuler</a>
                    <button type="submit" class="btn btn--primary"><i class="fas fa-check"></i> Inscrire l'étudiant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
