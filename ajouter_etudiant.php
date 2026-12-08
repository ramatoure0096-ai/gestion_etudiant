<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }

// 1. RÉCUPÉRATION DE L'ADMIN DEPUIS LA BDD
$admin_id = $_SESSION['admin_id'] ?? 0; 
$stmt_admin = $pdo->prepare("SELECT role, filiere FROM admins WHERE id = ?");
$stmt_admin->execute([$admin_id]);
$current_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

$role = $current_admin['role'] ?? '';
$filiere_nom_admin = $current_admin['filiere'] ?? '';
$message = "";

// 2. RÉCUPÉRER L'ID DE LA FILIÈRE DEPUIS LA TABLE FILIÈRES
$filiere_id_force = null;
if ($role !== 'super_admin' && !empty($filiere_nom_admin)) {
    $stmt_f = $pdo->prepare("SELECT id FROM filieres WHERE nom = ?");
    $stmt_f->execute([$filiere_nom_admin]);
    $filiere_id_force = $stmt_f->fetchColumn();
}

// Données pour les listes
$filieres_toutes = $pdo->query("SELECT * FROM filieres ORDER BY nom ASC")->fetchAll();
$classes = $pdo->query("SELECT * FROM classes ORDER BY nom ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $classe_id = !empty($_POST['classe_id']) ? $_POST['classe_id'] : null;
    
    $filiere_a_inserer = ($role === 'super_admin') ? ($_POST['filiere_id'] ?? null) : $filiere_id_force;

    if (!empty($nom) && $filiere_a_inserer) {
        try {
            $sql = "INSERT INTO etudiants (nom, prenom, filiere_id, classe_id) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $filiere_a_inserer, $classe_id]);
            $message = "<div style='background:#22c55e; color:white; padding:10px; border-radius:5px; margin-bottom:15px;'>Étudiant ajouté avec succès !</div>";
        } catch (PDOException $e) {
            $message = "<div style='background:#ef4444; color:white; padding:10px; border-radius:5px; margin-bottom:15px;'> Erreur BDD : " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div style='background:#f59e0b; color:white; padding:10px; border-radius:5px; margin-bottom:15px;'>Erreur : Nom manquant ou filière [" . $filiere_nom_admin . "] introuvable.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout Étudiant | INSG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { width: 100%; max-width: 500px; background: var(--card); padding: 40px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        h2 { margin-top: 0; color: var(--text); text-align: center; margin-bottom: 30px; }
        label { font-size: 0.8rem; color: var(--muted); font-weight: bold; text-transform: uppercase; }
        input, select { width: 100%; padding: 12px; margin: 8px 0 20px 0; background: #f8fafc; color: var(--text); border: 1px solid var(--border); border-radius: 8px; box-sizing: border-box; }
        .readonly { background: #e0f2fe; color: var(--accent); border: 1px dashed var(--accent); cursor: not-allowed; }
        
        /* Boutons */
        .btn-submit { width: 100%; padding: 15px; background: var(--accent); color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 1rem; }
        .btn-submit:hover { background: #0284c7; transform: translateY(-2px); }
        
        .btn-back { display: block; width: 100%; text-align: center; padding: 12px; margin-top: 15px; background: #f8fafc; color: var(--muted); text-decoration: none; border-radius: 8px; border: 1px solid var(--border); font-size: 0.9rem; transition: 0.3s; box-sizing: border-box; }
        .btn-back:hover { background: #e2e8f0; color: var(--text); }
    </style>
</head>
<body>
    <div style="width: 260px; position: fixed;"><?php include 'includes/barre_laterale.php'; ?></div>
    <div class="container">
        <h2>Ajouter un Étudiant</h2>
        <?= $message ?>
        
        <form method="POST">
            <label>NOM</label>
            <input type="text" name="nom" required placeholder="Ex: NDONG">

            <label>PRÉNOM</label>
            <input type="text" name="prenom" placeholder="Ex: Jean">

            <label>FILIÈRE</label>
            <?php if ($role === 'super_admin'): ?>
                <select name="filiere_id" required>
                    <option value="">-- Choisir la filière --</option>
                    <?php foreach($filieres_toutes as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= $f['nom'] ?></option>
                    <?php endforeach; ?>
                </select>
            <?php else: ?>
                <input type="text" class="readonly" value="<?= htmlspecialchars($filiere_nom_admin) ?>" readonly>
                <input type="hidden" name="filiere_id" value="<?= $filiere_id_force ?>">
                <p style="font-size:11px; color: #64748b; margin-top: -15px; margin-bottom: 20px;">
                    Mode auto : Seuls les étudiants de votre filière peuvent être ajoutés.
                </p>
            <?php endif; ?>

            <label>CLASSE</label>
            <select name="classe_id">
                <option value="">-- Sélectionner la classe (optionnel) --</option>
                <?php foreach($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> ENREGISTRER L'ÉTUDIANT
            </button>
        </form>

        <a href="etudiants.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</body>
</html>