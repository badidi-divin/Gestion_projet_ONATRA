<?php
    include '../model/connexion.php';
// Selection des divisions communales
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT * FROM division_commune WHERE nom LIKE '%$rech%'";
} else {
    $requete = "SELECT * FROM division_commune";
}

$req = $pdo->query($requete);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des divisions communales</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <!-- Menu principale -->
    <?php include 'menu.php'; ?>
    <div class="container-fluid" style="margin-top:100px">
        <form action="" method="get">
            <div class="form-group">
                <label class="control-label">Rechercher le nom de la commune</label>
                <input type="text" class="form-control" name="rech" placeholder="Entrer la commune..." value="<?php if(isset($rech)){echo $rech;} ?>">
            </div>
            <div class="form-group mt-2">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-commune.php" class="btn btn-success">Ajouter</a>
                <a href="Imprime-commune.php" class="btn btn-success">Imprimer</a>
            </div>
        </form>

        <div class="table-responsive mt-3">
            <table class="table table-striped">
                <thead style="background-color:black;color:white">
                    <th>ID</th>
                    <th>Nom Commune</th>
                    <th>Dates</th>
                    <th>ACTIONS</th>
                </thead>
                <tbody>
                    <?php while($commune = $req->fetch()){ ?>
                        <tr>
                            <td><?php echo $commune['id']; ?></td>
                            <td><?php echo $commune['nom']; ?></td>
                            <td><?php echo $commune['dates']; ?></td>
                            <td>
                                <a href="edit-commune.php?id=<?php echo $commune['id']; ?>" class="btn btn-primary">Editer</a>
                                <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontroller.php?id=<?php echo $commune['id']; ?>" class="btn btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
