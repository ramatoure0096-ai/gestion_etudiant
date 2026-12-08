<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

$admin_role = $_SESSION['admin_role'] ?? '';
$admin_filiere_id = $_SESSION['admin_filiere_id'] ?? null;
$message = "";

// Initialisation des variables pour éviter les erreurs d'affichage
$etudiants = [];
$etudiants_groupes = [];

// --- ENREGISTREMENT DE L'ABSENCE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO absences (etudiant_id, date_absence, heures_absence, motif, statut) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['etudiant_id'], 
        $_POST['date_absence'], 
        (int)$_POST['heures_absence'], 
        $_POST['motif'], 
        $_POST['statut']
    ]);
    $message = "<div style='color:#10b981; background:rgba(16,185,129,0.1); padding:15px; border-radius:10px; margin-bottom:20px; border:1px solid rgba(16,185,129,0.2);'>
                    <i class='fas fa-check-circle'></i> Absence enregistrée avec succès.
                </div>";
}

// --- RÉCUPÉRATION DES ÉTUDIANTS ---
if ($admin_role !== 'super_admin' && $admin_filiere_id) {
    // Admin de filière : ne voit que ses étudiants
    $stmt = $pdo->prepare("SELECT id, nom, prenom FROM etudiants WHERE filiere_id = ? ORDER BY nom ASC");
    $stmt->execute([$admin_filiere_id]);
    $etudiants = $stmt->fetchAll();
} else {
    // Surveillant Général : Groupement par filière pour plus de clarté
    $query = "SELECT f.nom AS nom_filiere, e.id, e.nom, e.prenom 
              FROM etudiants e 
              LEFT JOIN filieres f ON e.filiere_id = f.id 
              ORDER BY f.nom ASC, e.nom ASC";
    $stmt = $pdo->query($query);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $filiere = $row['nom_filiere'] ?? 'Sans Filière';
        $etudiants_groupes[$filiere][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Marquer Absence | INPTIC</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        .sidebar-container { width: 260px; position: fixed; height: 100vh; z-index: 1000; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .form-container { width: 100%; max-width: 600px; }
        header { margin-bottom: 30px; }
        header h1 { font-size: 2rem; color: var(--text); margin: 0; }
        .form-card { background: var(--card); padding: 35px; border-radius: 15px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        
        label { display: block; color: var(--muted); font-size: 0.8rem; font-weight: bold; margin-bottom: 8px; text-transform: uppercase; }
        
        /* Custom Select2 pour coller au design INPTIC Light */
        .select2-container--default .select2-selection--single {
            background-color: #f8fafc !important; border: 1px solid var(--border) !important; height: 50px !important; border-radius: 10px !important; display: flex; align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--text) !important; padding-left: 15px !important; }
        .select2-dropdown { background-color: #ffffff !important; color: var(--text) !important; border: 1px solid var(--border) !important; }
        .select2-search__field { background-color: #f1f5f9 !important; color: var(--text) !important; border: 1px solid var(--border) !important; }

        .input-field { width: 100%; padding: 14px; margin-bottom: 25px; border-radius: 10px; border: 1px solid var(--border); background: #f8fafc; color: var(--text); box-sizing: border-box; }
        .btn-save { background: var(--accent); color: white; font-weight: 800; border: none; padding: 16px; border-radius: 10px; cursor: pointer; width: 100%; text-transform: uppercase; transition: 0.2s; }
        .btn-save:hover { background: #0284c7; transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="sidebar-container">
        <?php include __DIR__ . '/includes/barre_laterale.php'; ?>
    </div>

    <main class="main-content">
        <div class="form-container">
            <header>
                <h1>Marquer une absence </h1>
                <p style="color: #64748b;">Enregistrement rapide des absences</p>
            </header>

            <div class="form-card">
                <?= $message ?>
                <form method="POST">
                    
                    <label>Sélectionner l'étudiant</label>
                    <select name="etudiant_id" class="js-search-etudiant input-field" required>
                        <option value="">-- Rechercher par nom --</option>
                        
                        <?php if ($admin_role === 'super_admin' && !empty($etudiants_groupes)): ?>
                            <?php foreach($etudiants_groupes as $filiere => $liste): ?>
                                <optgroup label=" <?= htmlspecialchars($filiere) ?>">
                                    <?php foreach($liste as $e): ?>
                                        <option value="<?= $e['id'] ?>">
                                            <?= htmlspecialchars(strtoupper($e['nom']) . ' ' . $e['prenom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php foreach($etudiants as $e): ?>
                                <option value="<?= $e['id'] ?>">
                                    <?= htmlspecialchars(strtoupper($e['nom']) . ' ' . $e['prenom']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                    <div style="display: flex; gap: 20px; margin-top: 10px;">
                        <div style="flex: 1;">
                            <label>Date</label>
                            <input type="date" name="date_absence" value="<?= date('Y-m-d') ?>" required class="input-field">
                        </div>
                        <div style="flex: 1;">
                            <label>Volume (H)</label>
                            <input type="number" name="heures_absence" min="1" max="8" value="2" required class="input-field">
                        </div>
                    </div>

                    <label>Motif</label>
                    <input type="text" name="motif" placeholder="Raison (optionnel)" class="input-field">

                    <label>Statut</label>
                    <select name="statut" class="input-field">
                        <option value="non_justifiee">Non Justifiée</option>
                        <option value="justifiee">Justifiée</option>
                    </select>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-search-etudiant').select2({
                placeholder: "Taper un nom...",
                width: '100%'
            });
        });
    </script>
</body>
</html>