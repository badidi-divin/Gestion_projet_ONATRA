<?php
include '../model/connexion.php';

// Requête pour récupérer les suivis avec les infos tâche et auteur
$requete = "SELECT s.*, t.titre AS titre_tache, CONCAT(e.prenom, ' ', e.nom) AS nom_auteur
            FROM suivis s
            LEFT JOIN taches t ON s.id_tache = t.id_tache
            LEFT JOIN employes e ON s.auteur = e.id_employe
            ORDER BY s.date_suivi DESC";

$stmt = $pdo->query($requete);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Suivis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        table th, table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
<div class="container-fluid" style="margin-top:50px;">
    <div class="d-flex justify-content-between no-print mb-3">
        <h2>Liste des Suivis</h2>
        <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Tâche</th>
                    <th>Auteur</th>
                    <th>Commentaire</th>
                    <th>Pourcentage (%)</th>
                    <th>Date du suivi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($suivi = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= $suivi['id_suivi'] ?></td>
                        <td><?= htmlspecialchars($suivi['titre_tache']) ?></td>
                        <td><?= htmlspecialchars($suivi['nom_auteur']) ?></td>
                        <td><?= htmlspecialchars($suivi['commentaire']) ?></td>
                        <td><?= $suivi['pourcentage'] ?>%</td>
                        <td><?= date('d/m/Y H:i', strtotime($suivi['date_suivi'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
