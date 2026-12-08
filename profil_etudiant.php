<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/includes/db.php';

if (!isset($_GET['id'])) { header('Location: etudiants.php'); exit(); }
$id = $_GET['id'];

// Récupération des infos de l'étudiant
$stmt = $pdo->prepare("
    SELECT e.*, c.nom AS nom_classe, f.nom AS nom_filiere 
    FROM etudiants e 
    LEFT JOIN classes c ON e.classe_id = c.id 
    LEFT JOIN filieres f ON e.filiere_id = f.id 
    WHERE e.id = ?
");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) { echo "Étudiant introuvable"; exit(); }

// --- PARTIE MODIFIÉE : Calcul des statistiques avec les HEURES ---
// On compte le nombre d'absences
$total_abs = $pdo->query("SELECT COUNT(*) FROM absences WHERE etudiant_id = $id")->fetchColumn();

// On fait la SOMME des heures d'absences
$total_heures = $pdo->query("SELECT SUM(heures_absence) FROM absences WHERE etudiant_id = $id")->fetchColumn() ?: 0;

$abs_justifiees = $pdo->query("SELECT COUNT(*) FROM absences WHERE etudiant_id = $id AND statut = 'justifiee'")->fetchColumn();
$abs_non_justifiees = $pdo->query("SELECT COUNT(*) FROM absences WHERE etudiant_id = $id AND statut = 'non_justifiee'")->fetchColumn();

// Taux de présence basé sur le total d'heures (Exemple : sur une base de 100h de cours)
$taux_presence = max(0, 100 - $total_heures); 

// Historique
$stmt_hist = $pdo->prepare("SELECT * FROM absences WHERE etudiant_id = ? ORDER BY date_absence DESC");
$stmt_hist->execute([$id]);
$historique = $stmt_hist->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil de <?= htmlspecialchars($etudiant['prenom']) ?> | INPTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --bg: #f1f5f9; 
            --card: #ffffff; 
            --accent: #0ea5e9; 
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }
        
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; display: flex; }

        .sidebar-wrapper { width: 260px; position: fixed; height: 100vh; z-index: 1000; border-right: 1px solid var(--border); background: #ffffff; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; min-height: 100vh; }

        .card { background: var(--card); border-radius: 16px; padding: 25px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .btn-back { color: var(--muted); text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 25px; transition: 0.2s; }
        .btn-back:hover { color: var(--accent); transform: translateX(-5px); }

        /* Grille de stats modifiée pour 5 colonnes pour inclure les HEURES */
        .stat-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; }
        
        .badge-status { padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .badge-j { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .badge-nj { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        @media print {
            .sidebar-wrapper, .btn-back, #btn-print-action { display: none !important; }
            body { background: white !important; color: #1e293b !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .card { background: white !important; color: #1e293b !important; border: 1px solid #e2e8f0 !important; border-bottom: 4px solid #0ea5e9 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>

    <div class="sidebar-wrapper">
        <?php include __DIR__ . '/includes/barre_laterale.php'; ?>
    </div>

    <main class="main-content">
        
        <a href="etudiants.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>

        <div class="card" style="display: flex; align-items: center; gap: 30px; border-left: 5px solid var(--accent);">
            <div style="width: 80px; height: 80px; background: rgba(56, 189, 248, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--accent);">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <h1 style="margin: 0; font-size: 1.8rem;">
                    <?= htmlspecialchars(strtoupper($etudiant['nom']) . ' ' . $etudiant['prenom']) ?>
                </h1>
                <p style="color: var(--muted); margin-top: 5px;">
                    <i class="fas fa-microchip"></i> <?= htmlspecialchars($etudiant['nom_filiere']) ?> 
                    <span style="margin: 0 10px; opacity: 0.3;">|</span> 
                    <i class="fas fa-layer-group"></i> <?= htmlspecialchars($etudiant['nom_classe']) ?>
                </p>
            </div>
        </div>

        <div class="stat-grid">
            <div class="card" style="text-align: center;">
                <p style="color: var(--muted); font-size: 0.7rem; text-transform: uppercase;">Total Absences</p>
                <h3 style="font-size: 1.8rem; margin:0;"><?= $total_abs ?></h3>
            </div>
            <div class="card" style="text-align: center; border-bottom: 3px solid var(--accent);">
                <p style="color: var(--accent); font-size: 0.7rem; text-transform: uppercase;">Total Heures</p>
                <h3 style="font-size: 1.8rem; margin:0;"><?= $total_heures ?>h</h3>
            </div>
            <div class="card" style="text-align: center; border-bottom: 3px solid #ef4444;">
                <p style="color: #ef4444; font-size: 0.7rem; text-transform: uppercase;">Non Justifiées</p>
                <h3 style="font-size: 1.8rem; margin:0;"><?= $abs_non_justifiees ?></h3>
            </div>
            <div class="card" style="text-align: center; border-bottom: 3px solid #22c55e;">
                <p style="color: #22c55e; font-size: 0.7rem; text-transform: uppercase;">Justifiées</p>
                <h3 style="font-size: 1.8rem; margin:0;"><?= $abs_justifiees ?></h3>
            </div>
            <div class="card" style="text-align: center;">
                <p style="color: var(--accent); font-size: 0.7rem; text-transform: uppercase;">Présence</p>
                <h3 style="font-size: 1.8rem; margin:0;"><?= $taux_presence ?>%</h3>
            </div>
        </div>

        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="padding: 20px 25px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.1rem; margin:0;">Historique détaillé</h2>
                <button id="btn-print-action" onclick="window.print()" style="background: var(--accent); color: #0d1f35; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 700;">
                   <i class="fas fa-print"></i> Imprimer Fiche
                </button>
            </div>
            
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: rgba(0,0,0,0.2);">
                    <tr>
                        <th style="padding: 15px 25px; color: var(--muted); font-size: 0.75rem; text-transform: uppercase; text-align: left;">Date</th>
                        <th style="padding: 15px 25px; color: var(--muted); font-size: 0.75rem; text-transform: uppercase; text-align: left;">Volume</th>
                        <th style="padding: 15px 25px; color: var(--muted); font-size: 0.75rem; text-transform: uppercase; text-align: left;">Motif</th>
                        <th style="padding: 15px 25px; color: var(--muted); font-size: 0.75rem; text-transform: uppercase; text-align: right;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($historique)): ?>
                        <tr><td colspan="4" style="padding: 40px; text-align: center; color: var(--muted);">Aucune absence. ✨</td></tr>
                    <?php else: ?>
                        <?php foreach($historique as $row): ?>
                        <tr style="border-top: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 18px 25px;"><?= date('d/m/Y', strtotime($row['date_absence'])) ?></td>
                            <td style="padding: 18px 25px; font-weight: bold; color: var(--accent);"><?= $row['heures_absence'] ?> h</td>
                            <td style="padding: 18px 25px; color: var(--muted);"><?= htmlspecialchars($row['motif'] ?: 'N/A') ?></td>
                            <td style="padding: 18px 25px; text-align: right;">
                                <span class="badge-status <?= $row['statut'] == 'justifiee' ? 'badge-j' : 'badge-nj' ?>">
                                    <?= $row['statut'] == 'justifiee' ? 'Justifiée' : 'Non Justifiée' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="print-only" style="display: none; margin-top: 50px; text-align: right;">
            <p>Fait à Libreville, le <?= date('d/m/Y') ?></p><br>
            <p style="font-weight: bold;">Le Surveillant Général</p>
        </div>
    </main>

    <style>
        @media print { .print-only { display: block !important; } }
    </style>
</body>
</html>