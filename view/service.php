<?php 
session_start(); 

require_once '../bdd/connexion.php';

$requete = "SELECT * FROM service WHERE 1=1";
$params = [];

if (!empty($_GET['mot1'])) {
    $requete .= " AND nom_service LIKE :code";
    $params['code'] = '%' . $_GET['mot1'] . '%';
}


$stmt = $pdo->prepare($requete);
$stmt->execute($params);
$resultat = $stmt;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Journaliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #c8102e;
            border-radius: 5px;
        }
        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }
        .card-header {
            background: linear-gradient(90deg, #002147, #c8102e);
            color: #fff;
            font-weight: bold;
        }

        h3 {
            color: #c8102e;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .table th {
            background-color: #dee2e6;
            color: #002147;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .header-bar {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
        }

        .header-bar h5 {
            color: #002147;
            margin: 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>
    <!-- Main Content -->
    <div class="main-content">
        <h3 class="mb-4">Liste des Service</h3>

        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
              <form method="get" class="row g-2">
    <div class="col-md-3">
        <input type="text" name="mot1" class="form-control" placeholder="nom_service..." value="<?= htmlspecialchars($_GET['mot1'] ?? '') ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Rechercher</button>
    </div>
    <div class="col-auto">
        <a href="ajout-service.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter</a>
    </div>
</form>

            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Liste des Services</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nom_Service</th>
                          
                            <th colspan="2" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['id']) ?></td>
                                <td><?= htmlspecialchars($et['nom_service']) ?></td>
                              
                              
                                
                              
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-service.php?id=<?= urlencode($et['id']) ?>" class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash"></i> Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucun service trouvé.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
