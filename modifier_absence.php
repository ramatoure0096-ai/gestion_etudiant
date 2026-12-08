<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

$message = "";

// 1. Vérifier si l'ID de l'absence est présent
if (!isset($_GET['id'])) {
    header('Location: absences.php');
    exit();
}

$absence_id = $_GET['id'];

// 2. Récupérer les données actuelles de l'absence et les infos de l'étudiant
$stmt = $pdo->prepare("
    SELECT a.*, e.nom, e.prenom 
    FROM absences a 
    JOIN etudiants e ON a.etudiant_id = e.id 
    WHERE a.id = ?
");
$stmt->execute([$absence_id]);
$absence = $stmt->fetch();

if (!$absence) {
    echo "Absence introuvable.";
    exit();
}

// 3. Traitement de la mise à jour
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date_abs = $_POST['date_absence'];
    $heures = (int)$_POST['heures_absence'];
    $motif = $_POST['motif'];
    $statut = $_POST['statut'];

    $update = $pdo->prepare("UPDATE absences SET date_absence = ?, heures_absence = ?, motif = ?, statut = ? WHERE id = ?");
    
    if ($update->execute([$date_abs, $heures, $motif, $statut, $absence_id])) {
        $message = "<div style='color:#10b981; background:rgba(16,185,129,0.1); padding:15px; border-radius:10px; margin-bottom:20px; border:1px solid rgba(16,185,129,0.2);'>
                        <i class='fas fa-check-circle'></i> Modification enregistrée avec succès !
                    </div>";
        // On rafraîchit les données pour l'affichage
        $absence['date_absence'] = $date_abs;
        $absence['heures_absence'] = $heures;
        $absence['motif'] = $motif;
        $absence['statut'] = $statut;
    } else {
        $message = "<div style='color:#ef4444; background:rgba(239,68,68,0.1); padding:15px; border-radius:10px; margin-bottom:20px; border:1px solid rgba(239,68,68,0.2);'>
                        Erreur lors de la mise à jour.
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Absence | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        .sidebar-container { width: 260px; position: fixed; height: 100vh; z-index: 1000; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .form-container { width: 100%; max-width: 500px; }
        .form-card { background: var(--card); padding: 30px; border-radius: 15px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        
        header h1 { color: var(--accent); font-size: 1.8rem; margin-bottom: 10px; }
        .student-name { background: #e0f2fe; color: var(--accent); padding: 10px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; text-align: center; }

        label { display: block; color: var(--muted); font-size: 0.8rem; font-weight: bold; margin-bottom: 8px; text-transform: uppercase; }
        .input-field { width: 100%; padding: 14px; margin-bottom: 20px; border-radius: 10px; border: 1px solid var(--border); background: #f8fafc; color: var(--text); box-sizing: border-box; outline: none; }
        .input-field:focus { border-color: var(--accent); }

        .btn-update { background: var(--accent); color: white; font-weight: 800; border: none; padding: 16px; border-radius: 10px; cursor: pointer; width: 100%; transition: 0.3s; }
        .btn-update:hover { transform: translateY(-2px); background: #0284c7; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: var(--muted); text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="sidebar-container">
        <?php include __DIR__ . '/includes/barre_laterale.php'; ?>
    </div>

    <main class="main-content">
        <div class="form-container">
            <header>
                <h1>Modifier l'absence </h1>
            </header>

            <div class="form-card">
                <?= $message ?>
                
                <div class="student-name">
                    <i class="fas fa-user-graduate"></i> <?= htmlspecialchars(strtoupper($absence['nom']) . ' ' . $absence['prenom']) ?>
                </div>

                <form method="POST">
                    <label>Date de l'absence</label>
                    <input type="date" name="date_absence" value="<?= $absence['date_absence'] ?>" required class="input-field">

                    <label>Nombre d'heures</label>
                    <input type="number" name="heures_absence" value="<?= $absence['heures_absence'] ?>" min="1" max="8" required class="input-field">

                    <label>Motif / Remarque</label>
                    <input type="text" name="motif" value="<?= htmlspecialchars($absence['motif']) ?>" placeholder="Ex: Maladie, retard..." class="input-field">

                    <label>Statut</label>
                    <select name="statut" class="input-field">
                        <option value="non_justifiee" <?= $absence['statut'] == 'non_justifiee' ? 'selected' : '' ?>> Non Justifiée</option>
                        <option value="justifiee" <?= $absence['statut'] == 'justifiee' ? 'selected' : '' ?>>Justifiée</option>
                    </select>

                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> METTRE À JOUR
                    </button>

                    <a href="profil_etudiant.php?id=<?= $absence['etudiant_id'] ?>" class="btn-cancel">
                        Annuler et retourner au profil
                    </a>
                </form>
            </div>
        </div>
    </main>

</body>
</html>