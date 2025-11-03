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
    <title>Gestion des Commissariats</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container-fluid" style="margin-top:100px">
        <form action="" method="get">
            <div class="form-group">
                <label class="control-label">Rechercher un commissariat</label>
                <input type="text" class="form-control" name="rech" placeholder="Entrer le nom ou type..." value="<?php if(isset($rech)){echo htmlspecialchars($rech);} ?>">
            </div>
            <div class="form-group mt-2">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-commissariat.php" class="btn btn-success">Ajouter</a>
                <a href="Imprime-commissariat.php" class="btn btn-success">Imprimer</a>
            </div>
        </form>

        <div class="table-responsive mt-3">
            <table class="table table-striped">
                <thead style="background-color:black;color:white">
                    <tr>
                        <th>ID</th>
                        <th>Nom Commissariat</th>
                        <th>Type</th>
                        <th>Parent</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($commissariat = $stmt->fetch()){ ?>
                        <tr>
                            <td><?php echo $commissariat['id_commissariat']; ?></td>
                            <td><?php echo htmlspecialchars($commissariat['nom']); ?></td>
                            <td><?php echo htmlspecialchars($commissariat['type']); ?></td>
                            <td><?php echo htmlspecialchars($commissariat['parent_nom'] ?? '-'); ?></td>
                            <td>
                                <a href="edit-commissariat.php?id=<?php echo $commissariat['id_commissariat']; ?>" class="btn btn-primary">Editer</a>
                                <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollercommissariat.php?id=<?php echo $commissariat['id_commissariat']; ?>" class="btn btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
