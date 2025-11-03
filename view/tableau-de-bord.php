<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['nom'])) {
    header('location:../index.php');
    exit();
}

// Statistiques générales
$totalPersonnel = $pdo->query("SELECT COUNT(*) FROM personnels")->fetchColumn();
$totalSemaines  = $pdo->query("SELECT COUNT(*) FROM semaine")->fetchColumn();

// Services
$services = $pdo->query("SELECT * FROM service")->fetchAll(PDO::FETCH_ASSOC);

// Requêtes filtrées
$conditions = [];
$params = [];
$joins = "INNER JOIN personnels p ON p.matricule = presence.code_journalier
          INNER JOIN service s ON s.id = presence.id_service";

if (!empty($_GET['service'])) {
    $conditions[] = "s.id = :service";
    $params['service'] = $_GET['service'];
}
if (!empty($_GET['debut']) && !empty($_GET['fin'])) {
    $conditions[] = "DATE(presence.dates) BETWEEN :debut AND :fin";
    $params['debut'] = $_GET['debut'];
    $params['fin']   = $_GET['fin'];
}
$where = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";

function getCount($pdo, $joins, $where, $params, $statut = null) {
    $sql = "SELECT COUNT(*) FROM presence $joins";
    if ($where || $statut) {
        $sql .= " " . ($where ? $where : "WHERE 1=1");
        if ($statut) $sql .= " AND presence.statut = :statut";
    }
    $stmt = $pdo->prepare($sql);
    if ($statut) $params['statut'] = $statut;
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

$totalPresence = getCount($pdo, $joins, $where, $params);
$nbPresent     = getCount($pdo, $joins, $where, $params, 'Present');
$nbRetard      = getCount($pdo, $joins, $where, $params, 'Retard');
$nbAbsent      = getCount($pdo, $joins, $where, $params, 'Absent');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Présences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }
        .sidebar {
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background: #1e293b;
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            color: #ddd;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: #fff;
        }
        .content {
            margin-left: 240px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 12px;
            color: white;
        }
        .card h3 {
            font-size: 2.2rem;
            font-weight: bold;
        }
        .bg-primary-gradient {
            background: linear-gradient(45deg, #2563eb, #1e40af);
        }
        .bg-success-gradient {
            background: linear-gradient(45deg, #22c55e, #15803d);
        }
        .bg-danger-gradient {
            background: linear-gradient(45deg, #ef4444, #991b1b);
        }
        .bg-warning-gradient {
            background: linear-gradient(45deg, #f59e0b, #92400e);
        }
        .bg-info-gradient {
            background: linear-gradient(45deg, #06b6d4, #0e7490);
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php include 'menu.php'; ?>
</div>

<div class="content">
    <h2 class="mb-1">👋 Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></h2>
    <p class="text-muted">Bienvenue sur votre tableau de bord de gestion des présences.</p>

    <!-- Filtres -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Service</label>
            <select name="service" class="form-select">
                <option value="">-- Tous les services --</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($_GET['service'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nom_service']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Date début</label>
            <input type="date" name="debut" class="form-control" value="<?= $_GET['debut'] ?? '' ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Date fin</label>
            <input type="date" name="fin" class="form-control" value="<?= $_GET['fin'] ?? '' ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="tableau_de_bord.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i></a>
        </div>
    </form>

    <?php if (!empty($_GET)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Filtres appliqués :</strong>
            <?= !empty($_GET['service']) ? "Service ID : {$_GET['service']} | " : '' ?>
            <?= (!empty($_GET['debut']) && !empty($_GET['fin'])) ? "Période : {$_GET['debut']} à {$_GET['fin']}" : '' ?>
        </div>
    <?php endif; ?>

    <!-- Statistiques -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card shadow-sm bg-primary-gradient p-3 text-center">
                <h3><?= $totalPersonnel ?></h3>
                <p>👥 Personnels</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-info-gradient p-3 text-center">
                <h3><?= $totalSemaines ?></h3>
                <p>📅 Semaines</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-warning-gradient p-3 text-center">
                <h3><?= $totalPresence ?></h3>
                <p>📋 Présences</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-success-gradient p-3 text-center">
                <h3><?= $nbPresent ?></h3>
                <p>✅ Présents</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm bg-danger-gradient p-3 text-center">
                <h3><?= $nbAbsent ?></h3>
                <p>❌ Absents</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
