<?php 
include '../model/connexion.php';

// Recherche des utilisateurs
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT * FROM utilisateurs 
                WHERE nom_utilisateur LIKE :rech OR role LIKE :rech
                ORDER BY nom_utilisateur ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT * FROM utilisateurs ORDER BY nom_utilisateur ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Utilisateurs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { margin-top: 100px; }
        .table thead { background-color: #002B5B; color: white; }
        .btn { min-width: 80px; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container-fluid">
        <h2 class="mb-4">Liste des Utilisateurs</h2>

        <form action="" method="get" class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="rech" placeholder="Nom ou rôle..." value="<?= isset($rech) ? htmlspecialchars($rech) : '' ?>">
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary" name="envoierech">Rechercher</button>
                <a href="inscription.php" class="btn btn-success">Ajouter</a>
                <a href="Imprime-utilisateur.php" class="btn btn-info">Imprimer</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Nom utilisateur</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Poste</th>
                        <th>Rôle</th>
                        <th>Actif</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($utilisateur = $stmt->fetch()){ ?>
                        <tr>
                            <td><?= $utilisateur['id'] ?></td>
                            <td><?= htmlspecialchars($utilisateur['prenom']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['nom']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['nom_utilisateur']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['email']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['telephone']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['poste']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['role']) ?></td>
                            <td><?= $utilisateur['actif'] ? 'Oui' : 'Non' ?></td>
                            <td><?= $utilisateur['date_creation'] ?></td>
                            <td>
                                <a href="edit-utilisateur.php?id=<?= $utilisateur['id'] ?>" class="btn btn-sm btn-primary">Editer</a>
                                <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollerutilisateur.php?id=<?= $utilisateur['id'] ?>" class="btn btn-sm btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if($stmt->rowCount() == 0): ?>
                        <tr><td colspan="11" class="text-center text-muted">Aucun utilisateur trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
