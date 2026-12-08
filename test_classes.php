<?php
require 'includes/db.php';
$stmt = $pdo->query('DESCRIBE classes');
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($result);
?>
