<?php
include '../model/connexion.php';

// Recherche des commissariats
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT c1.*, c2.nom AS parent_nom
                FROM commissariat c1
                LEFT JOIN commissariat c2 ON c1.parent_id = c2.id_commissariat
                WHERE c1.nom LIKE :rech OR c1.type LIKE :rech
                ORDER BY c1.nom ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT c1.*, c2.nom AS parent_nom
                FROM commissariat c1
                LEFT JOIN commissariat c2 ON c1.parent_id = c2.id_commissariat
                ORDER BY c1.nom ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression des Commissariats</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid" style="margin-top:50px">
        <h2 class="mb-4">Liste des Commissariats</h2>

        <div class="mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary">Imprimer cette page</button>
            <a href="commissariat.php" class="btn btn-secondary">Retour à la liste</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color:black;color:white">
                    <tr>
                        <th>ID</th>
                        <th>Nom Commissariat</th>
                        <th>Type</th>
                        <th>Parent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($commissariat = $stmt->fetch()){ ?>
                        <tr>
                            <td><?php echo $commissariat['id_commissariat']; ?></td>
                            <td><?php echo htmlspecialchars($commissariat['nom']); ?></td>
                            <td><?php echo htmlspecialchars($commissariat['type']); ?></td>
                            <td><?php echo htmlspecialchars($commissariat['parent_nom'] ?? '-'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
