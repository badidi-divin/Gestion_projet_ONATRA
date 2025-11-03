<?php
include '../model/connexion.php';


// Recherche des policiers
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT * FROM policier 
                WHERE nom LIKE :rech OR prenom LIKE :rech OR matricule LIKE :rech
                ORDER BY nom ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT * FROM policier ORDER BY nom ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Policiers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container-fluid" style="margin-top:100px">
        <form action="" method="get">
            <div class="form-group">
                <label class="control-label">Rechercher un policier</label>
                <input type="text" class="form-control" name="rech" placeholder="Nom, prénom ou matricule..." value="<?php if(isset($rech)){echo htmlspecialchars($rech);} ?>">
            </div>
            <div class="form-group mt-2">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-policier.php" class="btn btn-success">Ajouter</a>
                <a href="Imprime-policier.php" class="btn btn-success">Imprimer</a>
            </div>
        </form>

        <div class="table-responsive mt-3">
            <table class="table table-striped">
                <thead style="background-color:black;color:white">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Matricule</th>
                        <th>Grade</th>
                        <th>Date Recrutement</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($policier = $stmt->fetch()){ ?>
                        <tr>
                            <td><?php echo $policier['id']; ?></td>
                            <td><?php echo htmlspecialchars($policier['nom']); ?></td>
                            <td><?php echo htmlspecialchars($policier['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($policier['matricule']); ?></td>
                            <td><?php echo htmlspecialchars($policier['grade']); ?></td>
                            <td><?php echo htmlspecialchars($policier['date_recrutement']); ?></td>
                            <td>
                                <a href="edit-policier.php?id=<?php echo $policier['id']; ?>" class="btn btn-primary">Editer</a>
                                <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollerpolicier.php?id=<?php echo $policier['id']; ?>" class="btn btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
