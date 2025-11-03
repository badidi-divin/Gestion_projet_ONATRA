<?php
include '../model/connexion.php';

// Requête pour récupérer toutes les tâches avec le nom du projet et du responsable
$requete = "SELECT t.*, p.titre AS projet_titre, CONCAT(e.nom,' ',e.prenom) AS responsable_nom
            FROM taches t
            LEFT JOIN projets p ON t.id_projet = p.id_projet
            LEFT JOIN employes e ON t.responsable = e.id_employe
            ORDER BY t.date_debut ASC";
$stmt = $pdo->query($requete);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Tâches</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        th, td { font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="container-fluid" style="margin-top:20px">
    <div class="d-flex justify-content-between no-print mb-3">
        <h2>Liste des Tâches</h2>
        <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Projet</th>
                    <th>Responsable</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Progression (%)</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php while($tache = $stmt->fetch()){ ?>
                    <tr>
                        <td><?= $tache['id_tache'] ?></td>
                        <td><?= htmlspecialchars($tache['titre']) ?></td>
                        <td><?= htmlspecialchars($tache['description']) ?></td>
                        <td><?= htmlspecialchars($tache['projet_titre']) ?></td>
                        <td><?= htmlspecialchars($tache['responsable_nom']) ?></td>
                        <td><?= $tache['date_debut'] ?></td>
                        <td><?= $tache['date_fin'] ?></td>
                        <td><?= $tache['progression'] ?></td>
                        <td><?= $tache['statut'] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
