<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$current_page = basename($_SERVER['PHP_SELF']);
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>

<!-- On injecte une petite correction globale pour le layout -->
<style>
    body {
        margin: 0;
        padding: 0;
        display: flex;
    }
    .main-content {
        flex: 1;
        margin-left: 260px;
        min-height: 100vh;
        background: #f1f5f9;
    }
</style>

<aside class="sidebar">
    <!-- Logo INPTIC -->
    <div class="sidebar-logo">
        <div class="logo-badge">
            <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="13" cy="13" r="10" stroke="white" stroke-width="1.5"/>
                <path d="M13 3V23M3 13H23" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <rect x="10" y="10" width="6" height="6" rx="1" fill="#38bdf8"/>
            </svg>
        </div>
        <div class="logo-text">
            <span class="logo-acronym">INPTIC</span>
            <span class="logo-fullname">Gestion Absences</span>
        </div>
    </div>

    <!-- Infos Profil -->
    <div class="sidebar-user">
        <div class="user-avatar">
            <?php echo strtoupper(substr($admin_username, 0, 1)); ?>
        </div>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($admin_username); ?></span>
            <span class="user-role">En ligne</span>
        </div>
    </div>

    <!-- Liens de Navigation -->
    <nav class="sidebar-nav">
        <span class="nav-section-label">Menu Principal</span>

        <a href="dashboard.php" class="nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <a href="ajouter_etudiant.php" class="nav-link <?php echo $current_page === 'ajouter_etudiant.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i> Ajouter Étudiant
        </a>

        <a href="marquer_absences.php" class="nav-link <?php echo $current_page === 'marquer_absences.php' ? 'active' : ''; ?>">
            <i class="fas fa-check-square"></i> Marquer Absence
        </a>

        <a href="absences.php" class="nav-link <?php echo $current_page === 'absences.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i> Liste Absences
        </a>

        <a href="etudiants.php" class="nav-link <?php echo $current_page === 'etudiants.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> Liste Étudiants
        </a>

        <div class="nav-divider"></div>

        
    </nav>

    <!-- Footer Logout -->
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-power-off"></i> Déconnexion
        </a>
    </div>
</aside>

<style>
.sidebar {
    width: 260px;
    height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
}

.sidebar-logo {
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #e2e8f0;
}

.logo-badge {
    width: 35px; height: 35px;
    background: #0ea5e9;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
}

.logo-acronym { color: #1e293b; font-weight: 800; font-size: 1.1rem; display: block; }
.logo-fullname { color: #64748b; font-size: 0.65rem; text-transform: uppercase; }

.sidebar-user {
    padding: 15px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.user-avatar {
    width: 32px; height: 32px;
    background: #0ea5e9;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: bold; color: white;
}

.user-name { color: #1e293b; font-size: 0.85rem; font-weight: 600; display: block; }
.user-role { color: #22c55e; font-size: 0.7rem; }

.sidebar-nav { flex: 1; padding: 20px 15px; }
.nav-section-label { color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; padding: 0 10px 10px; display: block; }

.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    color: #475569;
    text-decoration: none;
    font-size: 0.9rem;
    border-radius: 8px;
    transition: 0.2s;
}

.nav-link i { width: 18px; text-align: center; }

.nav-link:hover { background: #f1f5f9; color: #0ea5e9; }
.nav-link.active { background: #e0f2fe; color: #0ea5e9; font-weight: 600; }

.nav-divider { height: 1px; background: #e2e8f0; margin: 15px 10px; }

.sidebar-footer { padding: 20px; border-top: 1px solid #e2e8f0; }
.logout-btn { color: #ef4444; text-decoration: none; font-size: 0.85rem; display: flex; align-items: center; gap: 10px; font-weight: 600; }
.logout-btn:hover { background: #fef2f2; border-radius: 8px; padding: 8px; margin: -8px; }
</style>