<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

$id = $_GET['id'] ?? 0;
$admin_role = $_SESSION['admin_role'] ?? ''; 

// --- LOGIQUE DE MISE À JOUR ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $classe_id = $_POST['classe_id'];
    $filiere_id = $_POST['filiere_id']; // Récupéré via hidden si disabled

    $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, prenom=?, classe_id=?, filiere_id=? WHERE id=?");
    $stmt->execute([$nom, $prenom, $classe_id, $filiere_id, $id]);
    
    header('Location: etudiants.php');
    exit();
}

// --- RÉCUPÉRATION DES INFOS ---
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id=?");
$stmt->execute([$id]);
$e = $stmt->fetch();
if (!$e) { die("Étudiant introuvable"); }

$classes = $pdo->query("SELECT * FROM classes ORDER BY nom ASC")->fetchAll();
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY nom ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --danger: #ef4444; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        
        /* STRUCTURE IDENTIQUE À LA LISTE ET AU DASHBOARD */
        .sidebar-container { 
            width: 260px; 
            position: fixed; 
            height: 100vh; 
            z-index: 1000;
        }

        .main-content { 
            margin-left: 260px; 
            width: calc(100% - 260px); 
            padding: 40px; 
            display: flex; 
            flex-direction: column; 
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 600px;
        }

        header { margin-bottom: 30px; }
        header h1 { font-size: 2rem; margin: 0; color: var(--text); }
        header p { color: var(--muted); margin-top: 5px; }

        .form-card { 
            background: var(--card); 
            padding: 35px; 
            border-radius: 15px; 
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        label { display: block; color: var(--muted); font-size: 0.8rem; font-weight: bold; margin-bottom: 8px; text-transform: uppercase; }
        
        .input-field { 
            width: 100%; 
            padding: 14px; 
            margin-bottom: 25px; 
            border-radius: 10px; 
            border: 1px solid var(--border); 
            background: #f8fafc; 
            color: var(--text); 
            font-size: 0.95rem;
            outline: none;
            box-sizing: border-box;
        }

        .input-field:focus { border-color: var(--accent); }

        /* Style pour le champ bloqué */
        .input-field:disabled {
            background: #e2e8f0;
            color: var(--muted);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .btn-save { 
            background: var(--accent); 
            color: white; 
            font-weight: 800; 
            border: none; 
            padding: 16px; 
            border-radius: 10px; 
            cursor: pointer; 
            width: 100%;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.2s ease;
        }

        .btn-save:hover { background: #0284c7; transform: translateY(-2px); }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-cancel:hover { color: var(--danger); }
    </style>
</head>
<body>

    <div class="sidebar-container">
        <?php include __DIR__ . '/includes/barre_laterale.php'; ?>
    </div>

    <main class="main-content">
        <div class="form-container">
            <header>
                <h1>Mise à jour du profil</h1>
                <p>Modification de l'étudiant <b>#INPTIC-<?= $e['id'] ?></b></p>
            </header>

            <div class="form-card">
                <form method="POST">
                    <label><i class="fas fa-id-card"></i> Nom de famille</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($e['nom']) ?>" required class="input-field">

                    <label><i class="fas fa-user"></i> Prénom</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>" required class="input-field">

                    <label><i class="fas fa-layer-group"></i> Classe</label>
                    <select name="classe_id" class="input-field">
                        <?php foreach($classes as $c): ?>
                            <option value="<?=$c['id']?>" <?= ($c['id'] == $e['classe_id']) ? 'selected' : '' ?>><?=$c['nom']?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>
                        <i class="fas fa-graduation-cap"></i> Filière 
                        <?= ($admin_role !== 'super_admin') ? '<small style="color:var(--danger)">(Verrouillée)</small>' : '' ?>
                    </label>
                    
                    <select name="filiere_id_display" class="input-field" <?= ($admin_role !== 'super_admin') ? 'disabled' : '' ?>>
                        <?php foreach($filieres as $f): ?>
                            <option value="<?=$f['id']?>" <?= ($f['id'] == $e['filiere_id']) ? 'selected' : '' ?>><?=$f['nom']?></option>
                        <?php endforeach; ?>
                    </select>
                    
                    <input type="hidden" name="filiere_id" value="<?= $e['filiere_id'] ?>">

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Sauvegarder les changements
                    </button>
                    
                    <a href="etudiants.php" class="btn-cancel">
                        <i class="fas fa-times"></i> Annuler la modification
                    </a>
                </form>
            </div>
        </div>
    </main>

</body>
</html>