<?php
include '../model/connexion.php';
include 'menu.php';

// Recherche des employés
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT * FROM employes 
                WHERE nom LIKE :rech OR prenom LIKE :rech OR poste LIKE :rech
                ORDER BY nom ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT * FROM employes ORDER BY nom ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Employés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { padding-top: 80px; background-color: #f8f9fa; }
        thead { background-color: #002B5B; color: white; }
        .btn-custom { transition: 0.3s; }
        .btn-custom:hover { transform: scale(1.05); }
    </style>
</head>
<body>

<div class="container-fluid">
    <h2 class="mb-4 text-dark">Liste des Employés</h2>

    <!-- Recherche et actions -->
    <form action="" method="get" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" name="rech" placeholder="Nom, prénom ou poste..." value="<?= isset($rech) ? htmlspecialchars($rech) : '' ?>">
        </div>
        <div class="col-md-8">
            <button type="submit" class="btn btn-primary btn-custom" name="envoierech">Rechercher</button>
            <a href="ajout-employe.php" class="btn btn-success btn-custom">Ajouter</a>
            <a href="imprime-employes.php" class="btn btn-info btn-custom">Imprimer</a>
        </div>
    </form>

    <!-- Tableau des employés -->
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Poste</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date d'embauche</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($employe = $stmt->fetch()){ ?>
                <tr>
                    <td><?= $employe['id_employe']; ?></td>
                    <td><?= htmlspecialchars($employe['nom']); ?></td>
                    <td><?= htmlspecialchars($employe['prenom']); ?></td>
                    <td><?= htmlspecialchars($employe['poste']); ?></td>
                    <td><?= htmlspecialchars($employe['email']); ?></td>
                    <td><?= htmlspecialchars($employe['telephone']); ?></td>
                    <td><?= $employe['date_embauche']; ?></td>
                    <td><?= $employe['statut']; ?></td>
                    <td>
                        <a href="edit-employe.php?id=<?= $employe['id_employe']; ?>" class="btn btn-sm btn-primary btn-custom">Editer</a>
                        <a href="../controllers/supprimecontrolleremploye.php?id=<?= $employe['id_employe']; ?>" onclick="return confirm('Etes-vous sûr de vouloir supprimer cet employé ?');" class="btn btn-sm btn-danger btn-custom">Supprimer</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
