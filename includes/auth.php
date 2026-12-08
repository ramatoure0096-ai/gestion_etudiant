<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php'); exit();
}

if (!function_exists('est_super_admin')) {
    function est_super_admin(): bool {
        return ($_SESSION['admin_role'] ?? '') === 'super_admin';
    }
}

if (!function_exists('get_filiere_id')) {
    function get_filiere_id(): ?int {
        $id = $_SESSION['admin_filiere_id'] ?? null;
        return ($id !== null && $id !== '') ? (int)$id : null;
    }
}

if (!function_exists('exiger_super_admin')) {
    function exiger_super_admin(): void {
        if (!est_super_admin()) {
            header('Location: dashboard.php'); exit();
        }
    }
}