<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

// On désactive l'affichage des warnings pour éviter de polluer le design
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

$admin_role = $_SESSION['admin_role'] ?? ''; 
$admin_filiere = $_SESSION['admin_filiere_nom'] ?? ''; 

$search = $_GET['search'] ?? '';
$classe_filter = $_GET['classe'] ?? '';
$filiere_filter = $_GET['filiere'] ?? '';

// --- LOGIQUE SQL POUR SUPER_ADMIN (référence image_67dbf0.png) ---
$query = "SELECT e.*, c.nom AS nom_classe, f.nom AS nom_filiere 
          FROM etudiants e 
          LEFT JOIN classes c ON e.classe_id = c.id 
          LEFT JOIN filieres f ON e.filiere_id = f.id 
          WHERE 1=1";

// Vérification du rôle détecté en base de données
if ($admin_role !== 'super_admin') {
    $query .= " AND f.nom = :admin_filiere";
}

if (!empty($search)) {
    $query .= " AND (e.nom LIKE :search OR e.prenom LIKE :search)";
}

if (!empty($classe_filter)) {
    $query .= " AND c.nom = :classe";
}

if ($admin_role === 'super_admin' && !empty($filiere_filter)) {
    $query .= " AND f.nom = :filiere";
}

$query .= " ORDER BY f.nom ASC, e.nom ASC";
$stmt = $pdo->prepare($query);

if ($admin_role !== 'super_admin') { 
    $stmt->bindValue(':admin_filiere', $admin_filiere); 
}
if (!empty($search)) { $stmt->bindValue(':search', "%$search%"); }
if (!empty($classe_filter)) { $stmt->bindValue(':classe', $classe_filter); }
if ($admin_role === 'super_admin' && !empty($filiere_filter)) { $stmt->bindValue(':filiere', $filiere_filter); }

$stmt->execute();
$etudiants = $stmt->fetchAll();

// Récupération dynamique des classes
$stmt_classes = $pdo->prepare("SELECT id, nom FROM classes ORDER BY nom");
$stmt_classes->execute();
$db_classes = $stmt_classes->fetchAll(PDO::FETCH_ASSOC);

// Récupération des filières pour le super_admin
$db_filieres = [];
if ($admin_role === 'super_admin') {
    $db_filieres = $pdo->query("SELECT id, nom FROM filieres ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Étudiants | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --danger: #ef4444; --edit: #10b981; --view: #6366f1; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        .sidebar-wrapper { width: 260px; position: fixed; height: 100vh; background: #ffffff; border-right: 1px solid var(--border); }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        
        /* Photo Profil */
        .img-profil { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent); }
        .no-profil { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: var(--muted); border: 1px dashed var(--border); }

        /* Filtres */
        .filter-bar { display: flex; gap: 15px; margin-bottom: 30px; background: var(--card); padding: 20px; border-radius: 12px; align-items: flex-end; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        input, select { background: #f8fafc; border: 1px solid var(--border); color: var(--text); padding: 12px; border-radius: 8px; outline: none; }
        .btn-search { background: var(--accent); color: white; border: none; padding: 0 25px; border-radius: 8px; font-weight: bold; cursor: pointer; height: 45px; }
        .btn-search:hover { background: #0284c7; }
        
        /* Table */
        .card-table { background: var(--card); border-radius: 15px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-top: 1px solid var(--border); }
        th { color: var(--muted); font-size: 0.75rem; text-transform: uppercase; background: #f8fafc; border-bottom: 2px solid var(--border); }
        
        .actions-cell { display: flex; gap: 12px; justify-content: flex-end; }
        .btn-action { text-decoration: none; font-size: 1.1rem; transition: 0.2s; }
        .btn-view { color: var(--view); }
        .btn-edit { color: var(--edit); }
        .btn-delete { color: var(--danger); }
        .btn-action:hover { opacity: 0.7; }
        .badge { background: #e0f2fe; color: var(--accent); padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 0.8rem; }
        
        @media print {
            .sidebar-wrapper { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .filter-bar, .actions-cell, th:last-child, td:last-child, header { display: none !important; }
            .card-table { border: 1px solid #ccc; box-shadow: none; margin-top: 15px; }
            body { background: white; color: black; }
            .print-header { display: block !important; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
            .print-header h2 { margin: 0; font-size: 1.5rem; text-transform: uppercase; }
            .print-header p { margin: 5px 0 0; color: #64748b; }
        }
        .print-header { display: none; }
    </style>
</head>
<body>
    <div class="sidebar-wrapper"><?php include 'includes/barre_laterale.php'; ?></div>

    <main class="main-content">
        <div class="print-header">
            <h2>Liste des Étudiants</h2>
            <p>Filière : <?= htmlspecialchars((string)($admin_role === 'super_admin' ? ($filiere_filter ?: 'Toutes') : $admin_filiere)) ?></p>
        </div>

        <header style="margin-bottom: 30px;">
            <h1>Étudiants</h1>
            <p style="color:#64748b;">
                Filière : <b><?= htmlspecialchars((string)($admin_role === 'super_admin' ? ($filiere_filter ?: 'Toutes') : $admin_filiere)) ?></b>
            </p>
        </header>

        <form class="filter-bar" method="GET">
            <input type="text" name="search" placeholder="Nom ou prénom..." value="<?= htmlspecialchars((string)$search) ?>" style="flex:2">
            
            <?php if ($admin_role === 'super_admin'): ?>
            <select name="filiere" style="flex:1">
                <option value="">Toutes les filières</option>
                <?php foreach($db_filieres as $f): ?>
                    <option value="<?= htmlspecialchars($f['nom']) ?>" <?= $filiere_filter == $f['nom'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>

            <select name="classe" style="flex:1">
                <option value="">Toutes les classes</option>
                <?php foreach($db_classes as $c): ?>
                    <option value="<?= htmlspecialchars($c['nom']) ?>" <?= $classe_filter == $c['nom'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> RECHERCHER</button>
            <button type="button" class="btn-search" style="background:var(--edit);" onclick="window.print()"><i class="fas fa-print"></i> IMPRIMER</button>
        </form>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>Profil</th>
                        <th>Nom & Prénom</th>
                        <th>Filière</th>
                        <th>Classe</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($etudiants): foreach($etudiants as $e): ?>
                    <tr>
                        <td>
                            <?php 
                            // Correction pour éviter le Warning "Undefined array key"
                            $photo = (isset($e['photo']) && !empty($e['photo'])) ? $e['photo'] : null;
                            if($photo): 
                            ?>
                                <img src="uploads/<?= htmlspecialchars((string)$photo) ?>" class="img-profil">
                            <?php else: ?>
                                <div class="no-profil"><i class="fas fa-user"></i></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <b style="color:#94a3b8;"><?= htmlspecialchars((string)$e['nom']) ?></b> 
                            <span style="color:#94a3b8;"><?= htmlspecialchars((string)$e['prenom']) ?></span>
                        </td>
                        <td><span style="color:#94a3b8;"><?= htmlspecialchars((string)($e['nom_filiere'] ?? 'N/A')) ?></span></td>
                        <td><span class="badge"><?= htmlspecialchars((string)($e['nom_classe'] ?? 'N/A')) ?></span></td>
                        <td>
                            <div class="actions-cell">
                                <a href="profil_etudiant.php?id=<?= $e['id'] ?>" class="btn-action btn-view" title="Détails"><i class="fas fa-eye"></i></a>
                                <a href="modifier_etudiant.php?id=<?= $e['id'] ?>" class="btn-action btn-edit" title="Modifier"><i class="fas fa-pen"></i></a>
                                <a href="supprimer_etudiant.php?id=<?= $e['id'] ?>" class="btn-action btn-delete" title="Supprimer" onclick="return confirm('Supprimer cet étudiant ?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#64748b;">Aucun étudiant trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>