<?php
// Connexion à la base de données
include '../model/connexion.php';

// Récupération de toutes les divisions communales
$req = $pdo->query("SELECT * FROM division_commune ORDER BY nom ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression des divisions communales</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container" style="margin-top:50px">
        <h2>Liste des divisions communales</h2>

        <button onclick="window.print()" class="btn btn-primary no-print mb-3">Imprimer</button>
        <a href="div-com.php" class="btn btn-secondary no-print mb-3">Retour</a>

        <table class="table table-bordered table-striped">
            <thead style="background-color:black; color:white">
                <tr>
                    <th>ID</th>
                    <th>Nom de la commune</th>
                    <th>Date d'ajout</th>
                </tr>
            </thead>
            <tbody>
                <?php while($commune = $req->fetch()){ ?>
                    <tr>
                        <td><?php echo $commune['id']; ?></td>
                        <td><?php echo htmlspecialchars($commune['nom']); ?></td>
                        <td><?php echo $commune['dates']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
