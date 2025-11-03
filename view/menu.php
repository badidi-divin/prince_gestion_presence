<style>
.sidebar {
    background: linear-gradient(180deg, #007bff, #6f42c1); /* Dégradé bleu -> violet */
    padding: 20px;
    height: 100vh;
    width: 250px;
    color: #ffffff;
    box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar h4 {
    color: #ffffff;
    border-bottom: 2px solid rgba(255,255,255,0.3);
    padding-bottom: 10px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sidebar .nav-link {
    color: #f8f9fa;
    margin-bottom: 12px;
    transition: all 0.3s ease;
    border-radius: 12px;
    padding: 10px 15px;
    display: flex;
    align-items: center;
}

.sidebar .nav-link:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    transform: translateX(5px);
}

.sidebar .nav-link.active {
    background: #ffffff;
    color: #6f42c1;
    font-weight: bold;
    box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
}

.sidebar .nav-link i {
    margin-right: 10px;
    font-size: 18px;
}

.logout {
    margin-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.3);
    padding-top: 15px;
}
</style>

<?php
$pageActive = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h4 class="mb-4 text-center">GESTION DE PRÉSENCE</h4>
   
    <ul class="nav nav-pills flex-column">
        <li>
            <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door"></i> Accueil
            </a>
        </li>
        <li>
            <a href="journalier.php" class="nav-link <?= $pageActive === 'journalier.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Personnel(s)
            </a>
        </li>
        <li>
            <a href="semaine.php" class="nav-link <?= $pageActive === 'semaine.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar-week"></i> Semaines
            </a>
        </li>
        <li>
            <a href="service.php" class="nav-link <?= $pageActive === 'service.php' ? 'active' : '' ?>">
                <i class="bi bi-briefcase"></i> Service
            </a>
        </li>
        <li>
            <a href="presence.php" class="nav-link <?= $pageActive === 'presence.php' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> Rapport de Prestation
            </a>
        </li>
    </ul>
    
    <div class="logout">
        <a class="nav-link" href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
        </a>
    </div>
</div>
