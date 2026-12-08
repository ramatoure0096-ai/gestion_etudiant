<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

$admin_role = $_SESSION['admin_role'] ?? ''; 
$admin_filiere = $_SESSION['admin_filiere_nom'] ?? ''; 

$search = $_GET['search'] ?? '';
$classe_filter = $_GET['classe'] ?? '';
$filiere_filter = $_GET['filiere'] ?? '';

// --- REQUÊTE SQL ADAPTATIVE ---
$query = "SELECT a.*, e.nom, e.prenom, c.nom AS nom_classe, f.nom AS nom_filiere 
          FROM absences a 
          JOIN etudiants e ON a.etudiant_id = e.id 
          LEFT JOIN classes c ON e.classe_id = c.id
          LEFT JOIN filieres f ON e.filiere_id = f.id
          WHERE 1=1";

if ($admin_role !== 'super_admin') {
    $query .= " AND f.nom = :admin_filiere";
}

if (!empty($search)) { $query .= " AND (e.nom LIKE :search OR e.prenom LIKE :search)"; }
if (!empty($classe_filter)) { $query .= " AND c.nom = :classe"; }
if ($admin_role === 'super_admin' && !empty($filiere_filter)) { $query .= " AND f.nom = :filiere"; }

$query .= " ORDER BY a.date_absence DESC";
$stmt = $pdo->prepare($query);

if ($admin_role !== 'super_admin') { $stmt->bindValue(':admin_filiere', $admin_filiere); }
if (!empty($search)) { $stmt->bindValue(':search', "%$search%"); }
if (!empty($classe_filter)) { $stmt->bindValue(':classe', $classe_filter); }
if ($admin_role === 'super_admin' && !empty($filiere_filter)) { $stmt->bindValue(':filiere', $filiere_filter); }

$stmt->execute();
$absences = $stmt->fetchAll();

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
    <title>Registre Absences | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #f1f5f9; --card: #ffffff; --accent: #0ea5e9; --danger: #ef4444; --edit: #10b981; --text: #1e293b; --muted: #64748b; --border: #e2e8f0; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; margin: 0; display: flex; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .filter-bar { display: flex; gap: 15px; margin-bottom: 30px; background: var(--card); padding: 20px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        input, select { background: #f8fafc; border: 1px solid var(--border); color: var(--text); padding: 12px; border-radius: 8px; flex: 1; }
        .btn-search { background: var(--accent); color: white; border: none; padding: 0 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .btn-search:hover { background: #0284c7; }
        .card-table { background: var(--card); border-radius: 15px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 18px; text-align: left; background: #f8fafc; border-bottom: 2px solid var(--border); color: var(--muted); text-transform: uppercase; font-size: 0.75rem;}
        td { padding: 18px; text-align: left; border-top: 1px solid var(--border); }
        .hour-tag { font-family: monospace; font-weight: bold; color: var(--accent); border: 1px solid rgba(14,165,233,0.3); padding: 4px 8px; border-radius: 4px; background: #e0f2fe; }
        
        @media print {
            .sidebar-wrapper, div[style*="position: fixed;"] { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .filter-bar, th:last-child, td:last-child, header { display: none !important; }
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
    <div style="width: 260px; position: fixed;"><?php include 'includes/barre_laterale.php'; ?></div>

    <main class="main-content">
        <div class="print-header">
            <h2>Registre des Absences</h2>
            <p>Statut : <?= $admin_role === 'super_admin' ? 'Contrôle Total' . ($filiere_filter ? ' - ' . htmlspecialchars($filiere_filter) : '') : htmlspecialchars($admin_filiere) ?></p>
        </div>

        <header style="margin-bottom: 30px;">
            <h1>Registre des Absences </h1>
            <p style="color:#64748b;">Statut : <b><?= $admin_role === 'super_admin' ? 'Contrôle Total ' : htmlspecialchars($admin_filiere) ?></b></p>
        </header>

        <form class="filter-bar" method="GET">
            <input type="text" name="search" placeholder="Nom étudiant..." value="<?= htmlspecialchars((string)$search) ?>">
            
            <?php if ($admin_role === 'super_admin'): ?>
            <select name="filiere">
                <option value="">Toutes les filières</option>
                <?php foreach($db_filieres as $f): ?>
                    <option value="<?= htmlspecialchars($f['nom']) ?>" <?= $filiere_filter == $f['nom'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>

            <select name="classe">
                <option value="">Toutes les classes</option>
                <?php foreach($db_classes as $c): ?>
                    <option value="<?= htmlspecialchars($c['nom']) ?>" <?= $classe_filter == $c['nom'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-search">FILTRER</button>
            <button type="button" class="btn-search" style="background:var(--edit); margin-left:10px;" onclick="window.print()"><i class="fas fa-print"></i> IMPRIMER</button>
        </form>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Étudiant</th>
                        <th>Filière</th>
                        <th>Heures</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($absences): foreach($absences as $a): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($a['date_absence'])) ?></td>
                        <td><b><?= htmlspecialchars($a['nom']) ?></b> <?= htmlspecialchars($a['prenom']) ?></td>
                        <td><span style="color:var(--accent);"><?= htmlspecialchars($a['nom_filiere']) ?></span></td>
                        <td><span class="hour-tag"><?= $a['heures_absence'] ?>h00</span></td>
                        <td style="text-align:right;">
                            <a href="modifier_absence.php?id=<?= $a['id'] ?>" style="color:var(--edit); margin-right:10px;"><i class="fas fa-pen"></i></a>
                            <a href="supprimer_absence.php?id=<?= $a['id'] ?>" style="color:var(--danger);" onclick="return confirm('Supprimer ?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center; padding:50px; color:#64748b;">Aucun enregistrement trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>