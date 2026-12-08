<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json');

// On demande tout, sans filtre (adieu le WHERE !)
$stmt = $pdo->query("SELECT id, nom FROM classes");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($classes);
?>