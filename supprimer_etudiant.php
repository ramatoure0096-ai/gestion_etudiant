<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Sécurité : On bloque l'accès si pas admin
if (!isset($_SESSION['admin_logged'])) { 
    header('Location: login.php'); 
    exit(); 
}

require_once __DIR__ . '/includes/db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    // 1. D'abord, on supprime les absences de cet étudiant pour éviter les erreurs SQL (contraintes)
    $stmt_abs = $pdo->prepare("DELETE FROM absences WHERE etudiant_id = ?");
    $stmt_abs->execute([$_GET['id']]);

    // 2. Ensuite, on supprime l'étudiant
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header('Location: etudiants.php?success=deleted');
exit();
?>