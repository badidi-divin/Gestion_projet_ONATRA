<?php
include '../model/connexion.php';

// Récupérer tous les SCIAT avec le nom de la commune
$req = $pdo->query("
    SELECT s.id, s.nom, d.nom AS commune
    FROM sciat s
    LEFT JOIN division_commune d ON s.division_communale_id = d.id
    ORDER BY s.nom ASC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression des SCIAT</title>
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
        <h2>Liste des SCIAT</h2>

        <button onclick="window.print()" class="btn btn-primary no-print mb-3">Imprimer</button>
        <a href="sciat.php" class="btn btn-secondary no-print mb-3">Retour</a>

        <table class="table table-bordered table-striped">
            <thead style="background-color:black; color:white">
                <tr>
                    <th>ID</th>
                    <th>Nom du SCIAT</th>
                    <th>Commune</th>
                </tr>
            </thead>
            <tbody>
                <?php while($sciat = $req->fetch()){ ?>
                    <tr>
                        <td><?php echo $sciat['id']; ?></td>
                        <td><?php echo htmlspecialchars($sciat['nom']); ?></td>
                        <td><?php echo htmlspecialchars($sciat['commune']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
