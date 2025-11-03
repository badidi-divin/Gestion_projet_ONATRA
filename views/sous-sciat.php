<?php
include '../model/connexion.php';

// Sélection des Sous-SCIAT avec jointure sur le SCIAT parent
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT ss.id, ss.nom, s.nom AS sciat 
                FROM sous_sciat ss
                LEFT JOIN sciat s ON ss.sciat_id = s.id
                WHERE ss.nom LIKE :rech";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT ss.id, ss.nom, s.nom AS sciat 
                FROM sous_sciat ss
                LEFT JOIN sciat s ON ss.sciat_id = s.id";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Sous-SCIAT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container-fluid" style="margin-top:100px">
        <form action="" method="get">
            <div class="form-group">
                <label class="control-label">Rechercher le nom du Sous-SCIAT</label>
                <input type="text" class="form-control" name="rech" placeholder="Entrer le Sous-SCIAT..." value="<?php if(isset($rech)){echo htmlspecialchars($rech);} ?>">
            </div>
            <div class="form-group mt-2">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-sous-sciat.php" class="btn btn-success">Ajouter</a>
                <a href="Imprime-sous-sciat.php" class="btn btn-success">Imprimer</a>
            </div>
        </form>

        <div class="table-responsive mt-3">
            <table class="table table-striped">
                <thead style="background-color:black;color:white">
                    <th>ID</th>
                    <th>Nom Sous-SCIAT</th>
                    <th>SCIAT Parent</th>
                    <th>ACTIONS</th>
                </thead>
                <tbody>
                    <?php while($ss = $stmt->fetch()){ ?>
                        <tr>
                            <td><?php echo $ss['id']; ?></td>
                            <td><?php echo htmlspecialchars($ss['nom']); ?></td>
                            <td><?php echo htmlspecialchars($ss['sciat']); ?></td>
                            <td>
                                <a href="edit-sous-sciat.php?id=<?php echo $ss['id']; ?>" class="btn btn-primary">Editer</a>
                                <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollersoussciat.php?id=<?php echo $ss['id']; ?>" class="btn btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
