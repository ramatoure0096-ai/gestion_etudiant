<?php
// Barre latérale de l'espace administration (incluse par includes/header.php).
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/helpers.php';

$current_page   = basename($_SERVER['PHP_SELF']);
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$admin_est_sg   = ($_SESSION['admin_role'] ?? '') === 'super_admin';
$admin_role_lib = $admin_est_sg
    ? 'Surveillant général'
    : 'Admin · ' . ($_SESSION['admin_filiere_nom'] ?? 'Filière');

// Pages "enfants" rattachées à une entrée du menu
$groupes = [
    'dashboard.php'        => ['dashboard.php'],
    'etudiants.php'        => ['etudiants.php', 'profil_etudiant.php', 'modifier_etudiant.php'],
    'ajouter_etudiant.php' => ['ajouter_etudiant.php'],
    'absences.php'         => ['absences.php', 'modifier_absence.php'],
    'marquer_absences.php' => ['marquer_absences.php'],
];
$actif = function (string $page) use ($groupes, $current_page): string {
    return in_array($current_page, $groupes[$page] ?? [$page], true) ? ' is-active' : '';
};
?>
<aside class="sidebar" id="sidebar">
    <div class="tricolore"></div>

    <a href="dashboard.php" class="sidebar__brand" title="Tableau de bord">
        <img src="img/logo-inptic.png" alt="INPTIC — Institut National de la Poste, des Technologies de l'Information et de la Communication">
    </a>
    <div class="sidebar__app">Gestion des absences</div>

    <nav class="sidebar__nav">
        <span class="nav-label">Vue d'ensemble</span>
        <a href="dashboard.php" class="nav-link<?= $actif('dashboard.php') ?>">
            <i class="fas fa-chart-simple"></i> Tableau de bord
        </a>

        <span class="nav-label">Étudiants</span>
        <a href="etudiants.php" class="nav-link<?= $actif('etudiants.php') ?>">
            <i class="fas fa-user-graduate"></i> Liste des étudiants
        </a>
        <a href="ajouter_etudiant.php" class="nav-link<?= $actif('ajouter_etudiant.php') ?>">
            <i class="fas fa-user-plus"></i> Inscrire un étudiant
        </a>

        <span class="nav-label">Absences</span>
        <a href="marquer_absences.php" class="nav-link<?= $actif('marquer_absences.php') ?>">
            <i class="fas fa-calendar-plus"></i> Saisir une absence
        </a>
        <a href="absences.php" class="nav-link<?= $actif('absences.php') ?>">
            <i class="fas fa-clipboard-list"></i> Registre des absences
        </a>
    </nav>

    <div class="sidebar__foot">
        <div class="user-card">
            <div class="avatar"><?= e(mb_strtoupper(mb_substr($admin_username, 0, 1))) ?></div>
            <div>
                <div class="user-card__name"><?= e($admin_username) ?></div>
                <div class="user-card__role"><?= e($admin_role_lib) ?></div>
            </div>
        </div>
        <a href="logout.php" class="logout"><i class="fas fa-arrow-right-from-bracket"></i> Se déconnecter</a>
    </div>
</aside>
