<?php
include '../model/connexion.php';

// Récupération des projets avec le nom du chef de projet
$requete = "SELECT p.*, CONCAT(e.prenom,' ',e.nom) AS chef_nom 
            FROM projets p
            LEFT JOIN employes e ON p.chef_projet = e.id_employe";

if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete .= " WHERE p.titre LIKE :rech OR e.nom LIKE :rech OR e.prenom LIKE :rech ";
    $requete .= " ORDER BY p.date_debut ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete .= " ORDER BY p.date_debut ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Projets</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        body {
            padding: 20px;
        }
        table {
            font-size: 0.9rem;
        }
        thead {
            background-color: #002B5B;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container-fluid">

        <div class="d-flex justify-content-between no-print mb-3">
            <h2>Liste des Projets</h2>
            <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Chef de projet</th>
                        <th>Date début</th>
                        <th>Date fin prévue</th>
                        <th>Date fin réelle</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($projet = $stmt->fetch()){ ?>
                        <tr>
                            <td><?= $projet['id_projet']; ?></td>
                            <td><?= htmlspecialchars($projet['titre']); ?></td>
                            <td><?= htmlspecialchars($projet['description']); ?></td>
                            <td><?= htmlspecialchars($projet['chef_nom']); ?></td>
                            <td><?= $projet['date_debut']; ?></td>
                            <td><?= $projet['date_fin_prevue']; ?></td>
                            <td><?= $projet['date_fin_reelle']; ?></td>
                            <td><?= $projet['statut']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
