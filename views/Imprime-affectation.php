<?php
include '../model/connexion.php';

// Recherche des affectations
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT a.*, p.nom AS nom_policier, p.prenom AS prenom_policier, 
                       c.nom AS nom_commissariat
                FROM affectation a
                LEFT JOIN policier p ON a.policier_id = p.id
                LEFT JOIN commissariat c ON a.commissariat_id = c.id_commissariat
                WHERE p.nom LIKE :rech OR p.prenom LIKE :rech OR c.nom LIKE :rech
                ORDER BY a.date_debut ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT a.*, p.nom AS nom_policier, p.prenom AS prenom_policier, 
                       c.nom AS nom_commissariat
                FROM affectation a
                LEFT JOIN policier p ON a.policier_id = p.id
                LEFT JOIN commissariat c ON a.commissariat_id = c.id_commissariat
                ORDER BY a.date_debut ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Affectations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
   

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center no-print mb-3">
            <h2>Liste des Affectations</h2>
            <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
        </div>

        <form action="" method="get" class="no-print mb-3">
            <div class="form-group">
                <label class="control-label">Rechercher une affectation</label>
                <input type="text" class="form-control" name="rech" placeholder="Nom policier ou commissariat..." value="<?php if(isset($rech)){echo htmlspecialchars($rech);} ?>">
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-affectation.php" class="btn btn-success">Ajouter</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color:black;color:white">
                    <tr>
                        <th>ID</th>
                        <th>Policier</th>
                        <th>Commissariat</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($affectation = $stmt->fetch()){ ?>
                        <tr>
                            <td><?php echo $affectation['id']; ?></td>
                            <td><?php echo htmlspecialchars($affectation['nom_policier'].' '.$affectation['prenom_policier']); ?></td>
                            <td><?php echo htmlspecialchars($affectation['nom_commissariat']); ?></td>
                            <td><?php echo htmlspecialchars($affectation['date_debut']); ?></td>
                            <td><?php echo htmlspecialchars($affectation['date_fin'] ?? '-'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
