<?php
include '../model/connexion.php';

// Récupérer tous les Sous-SCIAT avec le nom du SCIAT parent
$req = $pdo->query("
    SELECT ss.id, ss.nom, s.nom AS sciat
    FROM sous_sciat ss
    LEFT JOIN sciat s ON ss.sciat_id = s.id
    ORDER BY ss.nom ASC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression des Sous-SCIAT</title>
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
        <h2>Liste des Sous-SCIAT</h2>

        <button onclick="window.print()" class="btn btn-primary no-print mb-3">Imprimer</button>
        <a href="sous-sciat.php" class="btn btn-secondary no-print mb-3">Retour</a>

        <table class="table table-bordered table-striped">
            <thead style="background-color:black; color:white">
                <tr>
                    <th>ID</th>
                    <th>Nom du Sous-SCIAT</th>
                    <th>SCIAT Parent</th>
                </tr>
            </thead>
            <tbody>
                <?php while($ss = $req->fetch()){ ?>
                    <tr>
                        <td><?php echo $ss['id']; ?></td>
                        <td><?php echo htmlspecialchars($ss['nom']); ?></td>
                        <td><?php echo htmlspecialchars($ss['sciat']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
