<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Sécurité : Seul un admin connecté peut supprimer
if (!isset($_SESSION['admin_logged'])) { 
    header('Location: login.php'); 
    exit(); 
}

require_once __DIR__ . '/includes/db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    // On prépare la suppression
    $stmt = $pdo->prepare("DELETE FROM absences WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

// Redirection directe vers la liste avec un petit paramètre pour confirmer (optionnel)
header('Location: absences.php?deleted=1');
exit();
?>