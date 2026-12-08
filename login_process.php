<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); exit();
}

require_once __DIR__ . '/includes/db.php';

$username     = trim($_POST['username'] ?? '');
$password     = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    header('Location: login.php?error=champs_vides'); exit();
}

// Mot de passe en MD5
$password_md5 = md5($password);

$stmt = $pdo->prepare("
    SELECT * FROM admins
    WHERE username = ? AND password = ?
");
$stmt->execute([$username, $password_md5]);
$admin = $stmt->fetch();

if (!$admin) {
    header('Location: login.php?error=identifiants_incorrects'); exit();
}

// Récupérer l'ID de la filière depuis son nom
$filiere_id  = null;
$filiere_nom = $admin['filiere'] ?? '';

if (!empty($filiere_nom)) {
    $stmt2 = $pdo->prepare("SELECT id FROM filieres WHERE nom = ?");
    $stmt2->execute([$filiere_nom]);
    $row        = $stmt2->fetch();
    $filiere_id = $row['id'] ?? null;
}

$_SESSION['admin_logged']      = true;
$_SESSION['admin_id']          = $admin['id'];
$_SESSION['admin_username']    = $admin['username'];
$_SESSION['admin_role']        = $admin['role'];
$_SESSION['admin_filiere_id']  = $filiere_id;
$_SESSION['admin_filiere_nom'] = $filiere_nom;

header('Location: dashboard.php'); exit();