<?php
include '../model/connexion.php';

// Recherche des ressources
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT r.*, p.titre AS projet_titre
                FROM ressources r
                LEFT JOIN projets p ON r.id_projet = p.id_projet
                WHERE r.designation LIKE :rech OR p.titre LIKE :rech
                ORDER BY r.id_ressource ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT r.*, p.titre AS projet_titre
                FROM ressources r
                LEFT JOIN projets p ON r.id_projet = p.id_projet
                ORDER BY r.id_ressource ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Ressources</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container-fluid">

    <form action="" method="get" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <input type="text" class="form-control" name="rech" placeholder="Désignation ou projet..." value="<?= isset($rech) ? htmlspecialchars($rech) : '' ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-ressource.php" class="btn btn-success">Ajouter</a>
                <a href="imprime-ressources.php" class="btn btn-primary">Imprimer</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="bg-dark text-white">
                <tr>
                    <th>ID</th>
                    <th>Désignation</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Coût unitaire</th>
                    <th>Projet</th>
                    <th>Date allocation</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($ressource = $stmt->fetch()){ ?>
                    <tr>
                        <td><?= $ressource['id_ressource']; ?></td>
                        <td><?= htmlspecialchars($ressource['designation']); ?></td>
                        <td><?= $ressource['type']; ?></td>
                        <td><?= $ressource['quantite']; ?></td>
                        <td><?= $ressource['cout_unitaire']; ?></td>
                        <td><?= htmlspecialchars($ressource['projet_titre']); ?></td>
                        <td><?= $ressource['date_allocation']; ?></td>
                        <td>
                            <a href="edit-ressource.php?id=<?= $ressource['id_ressource']; ?>" class="btn btn-primary btn-sm">Editer</a>
                            <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollerressource.php?id=<?= $ressource['id_ressource']; ?>" class="btn btn-danger btn-sm">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
