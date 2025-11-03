<?php 
session_start(); 
include '../bdd/connexion.php'; 

$conditions = [];
$params = [];

if (!empty($_GET['mot1'])) { $conditions[] = "p.code_journalier LIKE :mot1"; $params['mot1'] = "%" . $_GET['mot1'] . "%"; }
if (!empty($_GET['statut'])) { $conditions[] = "p.statut = :statut"; $params['statut'] = $_GET['statut']; }
if (!empty($_GET['service'])) { $conditions[] = "p.id_service = :service"; $params['service'] = $_GET['service']; }
if (!empty($_GET['jour'])) { $conditions[] = "p.id_jour = :jour"; $params['jour'] = $_GET['jour']; }
if (!empty($_GET['semaine'])) { $conditions[] = "p.id_semaine = :semaine"; $params['semaine'] = $_GET['semaine']; }
if (!empty($_GET['debut']) && !empty($_GET['fin'])) { $conditions[] = "p.dates BETWEEN :debut AND :fin"; $params['debut'] = $_GET['debut']; $params['fin'] = $_GET['fin']; }

$where = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

// Requête principale
$query = "SELECT p.*, pers.nom, pers.postnom, s.nom_service 
          FROM presence p
          LEFT JOIN personnels pers ON p.code_journalier = pers.matricule
          LEFT JOIN service s ON p.id_service = s.id
          $where
          ORDER BY p.id_presence DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$resultat = $stmt;

$jours = $pdo->query("SELECT * FROM jour")->fetchAll();
$semaines = $pdo->query("SELECT * FROM semaine")->fetchAll();
$services = $pdo->query("SELECT * FROM service")->fetchAll();
$totalPresence = $stmt->rowCount();
$totalPresent = $pdo->prepare("SELECT COUNT(*) FROM presence WHERE statut='Present'"); $totalPresent->execute(); $totalPresent = $totalPresent->fetchColumn();
$totalAbsent = $pdo->prepare("SELECT COUNT(*) FROM presence WHERE statut='Absent'"); $totalAbsent->execute(); $totalAbsent = $totalAbsent->fetchColumn();
$totalRetard = $pdo->prepare("SELECT COUNT(*) FROM presence WHERE statut='Retard'"); $totalRetard->execute(); $totalRetard = $totalRetard->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Présences</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin:0; }
    .wrapper { display: flex; min-height: 100vh; }
    /* Sidebar */
    .sidebar {
        width: 250px;
        background: linear-gradient(180deg,#1e3a8a,#2563eb);
        color:white;
        padding:20px;
    }
    .sidebar h4 { color:#fff; text-align:center; margin-bottom:20px; font-weight:bold; }
    .sidebar a {
        display:block;
        color:#cbd5e1;
        padding:10px;
        margin-bottom:8px;
        border-radius:8px;
        text-decoration:none;
        transition:.3s;
    }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); color:white; transform:translateX(5px); }
    .sidebar a i { margin-right:8px; }
    .logout { margin-top:20px; border-top:1px solid rgba(255,255,255,0.3); padding-top:15px; }
    /* Main Content */
    .main-content { flex-grow:1; padding:30px; }
    h3 { color:#1e3a8a; margin-bottom:20px; }
    /* Stats cards */
    .stats-card { border-radius:12px; color:white; padding:20px; text-align:center; font-weight:bold; }
    .bg-gradient-blue { background:linear-gradient(45deg,#3b82f6,#1e40af); }
    .bg-gradient-green { background:linear-gradient(45deg,#22c55e,#15803d); }
    .bg-gradient-red { background:linear-gradient(45deg,#ef4444,#991b1b); }
    .bg-gradient-yellow { background:linear-gradient(45deg,#facc15,#b45309); }
    /* Filters */
    .card-header { background:#2563eb; color:white; font-weight:bold; border-radius:8px 8px 0 0; }
    /* Table */
    table { background:white; border-radius:8px; overflow:hidden; }
    table th { background:#e5e7eb; color:#1e3a8a; font-weight:bold; }
    table tr:hover { background:#f1f5f9; }
    .btn-icon i { margin-right:5px; }
</style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>GESTION DE PRÉSENCE</h4>
        <a href="tableau-de-bord.php" class="nav-link active"><i class="bi bi-house-door"></i> Accueil</a>
        <a href="journalier.php" class="nav-link"><i class="bi bi-people"></i> Personnel(s)</a>
        <a href="semaine.php" class="nav-link"><i class="bi bi-calendar-week"></i> Semaines</a>
        <a href="service.php" class="nav-link"><i class="bi bi-briefcase"></i> Service</a>
        <a href="presence.php" class="nav-link"><i class="bi bi-file-earmark-bar-graph"></i> Rapport de Prestation</a>
        <div class="logout">
            <a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h3>Filtrage des Présences</h3>

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3"><div class="stats-card bg-gradient-blue shadow"><?= $totalPresence ?><p>Total Présences</p></div></div>
            <div class="col-md-3"><div class="stats-card bg-gradient-green shadow"><?= $totalPresent ?><p>Présents</p></div></div>
            <div class="col-md-3"><div class="stats-card bg-gradient-red shadow"><?= $totalAbsent ?><p>Absents</p></div></div>
            <div class="col-md-3"><div class="stats-card bg-gradient-yellow shadow"><?= $totalRetard ?><p>Retard</p></div></div>
        </div>

        <!-- Formulaire de filtres -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header"><i class="bi bi-funnel"></i> Filtres</div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-2"><input type="text" name="mot1" class="form-control" placeholder="Code Journalier" value="<?= htmlspecialchars($_GET['mot1'] ?? '') ?>"></div>
                    <div class="col-md-2">
                        <select name="statut" class="form-select">
                            <option value="">-- Statut --</option>
                            <option value="Present" <?= ($_GET['statut'] ?? '')=='Present'?'selected':'' ?>>Présent</option>
                            <option value="Retard" <?= ($_GET['statut'] ?? '')=='Retard'?'selected':'' ?>>Retard</option>
                            <option value="Absent" <?= ($_GET['statut'] ?? '')=='Absent'?'selected':'' ?>>Absent</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="service" class="form-select">
                            <option value="">-- Service --</option>
                            <?php foreach($services as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($_GET['service'] ?? '')==$s['id']?'selected':'' ?>><?= $s['nom_service'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="jour" class="form-select">
                            <option value="">-- Jour --</option>
                            <?php foreach($jours as $j): ?>
                            <option value="<?= $j['id_jour'] ?>" <?= ($_GET['jour'] ?? '')==$j['id_jour']?'selected':'' ?>><?= $j['nom_jour'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="semaine" class="form-select">
                            <option value="">-- Semaine --</option>
                            <?php foreach($semaines as $s): ?>
                            <option value="<?= $s['id_semaine'] ?>" <?= ($_GET['semaine'] ?? '')==$s['id_semaine']?'selected':'' ?>>Du <?= $s['date_debut'] ?> au <?= $s['date_fin'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-1"><input type="date" name="debut" class="form-control" value="<?= $_GET['debut'] ?? '' ?>"></div>
                    <div class="col-md-1"><input type="date" name="fin" class="form-control" value="<?= $_GET['fin'] ?? '' ?>"></div>
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filtrer</button>
                        <a href="ajout-Presence.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Ajouter</a>
                        <a href="?" class="btn btn-secondary">Réinitialiser</a>
                        <a href="imprimer_presence.php?<?= http_build_query($_GET) ?>" class="btn btn-danger"><i class="bi bi-printer"></i> Imprimer</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau des présences -->
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Journalier</th>
                        <th>Service</th>
                        <th>Semaine</th>
                        <th>Jour</th>
                        <th>Statut</th>
                    
                        <th>Observation</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($et=$resultat->fetch()): ?>
                    <tr>
                        <td><?= $et['id_presence']; ?></td>
                        <td><?= htmlspecialchars($et['code_journalier']) ?> - <?= htmlspecialchars($et['nom'].' '.$et['postnom']) ?></td>
                        <td><?= htmlspecialchars($et['nom_service'] ?? 'Non défini') ?></td>
                        <td><?php $sem=$pdo->query("SELECT * FROM semaine WHERE id_semaine='{$et['id_semaine']}'")->fetch(); echo "Du ".$sem['date_debut']." au ".$sem['date_fin']; ?></td>
                        <td><?php $jour=$pdo->query("SELECT * FROM jour WHERE id_jour='{$et['id_jour']}'")->fetch(); echo $jour['nom_jour']; ?></td>
                        <td><span class="badge bg-<?= $et['statut']=='Present'?'success':($et['statut']=='Retard'?'warning':'danger') ?>"><?= $et['statut'] ?></span></td>
                        
                        <td><?= htmlspecialchars($et['observation']) ?></td>
                        <td><?= $et['dates'] ?></td>
                        <td>
                            <a href="editer-presence.php?id=<?= $et['id_presence'] ?>" class="btn btn-sm btn-success"><i class="bi bi-pencil"></i></a>
                            <a onclick="return confirm('Etes-vous sûr???')" href="../model/supprimer-presence.php?id=<?= $et['id_presence'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile ?>
                    <?php if($resultat->rowCount()===0): ?>
                    <tr><td colspan="10" class="text-center text-muted">Aucune présence trouvée.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
