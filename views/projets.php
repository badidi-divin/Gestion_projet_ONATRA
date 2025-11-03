<?php
include '../model/connexion.php';

// Recherche des projets
if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete = "SELECT p.*, e.nom AS chef_nom, e.prenom AS chef_prenom 
                FROM projets p 
                LEFT JOIN employes e ON p.chef_projet = e.id_employe
                WHERE p.titre LIKE :rech OR e.nom LIKE :rech OR e.prenom LIKE :rech
                ORDER BY p.titre ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete = "SELECT p.*, e.nom AS chef_nom, e.prenom AS chef_prenom 
                FROM projets p 
                LEFT JOIN employes e ON p.chef_projet = e.id_employe
                ORDER BY p.titre ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des Projets</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container-fluid" >
    <form action="" method="get" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Rechercher un projet</label>
                <input type="text" class="form-control" name="rech" placeholder="Titre ou chef de projet..." value="<?php if(isset($rech)){echo htmlspecialchars($rech);} ?>">
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-projet.php" class="btn btn-success">Ajouter</a>
                <a href="imprime-projets.php" class="btn btn-primary">Imprimer</a>
            </div>
        </div>
    </form>

    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Chef de Projet</th>
                    <th>Date Début</th>
                    <th>Date Fin Prévue</th>
                    <th>Date Fin Réelle</th>
                    <th>Statut</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($projet = $stmt->fetch()){ ?>
                    <tr>
                        <td><?= $projet['id_projet'] ?></td>
                        <td><?= htmlspecialchars($projet['titre']) ?></td>
                        <td><?= htmlspecialchars($projet['description']) ?></td>
                        <td><?= htmlspecialchars($projet['chef_nom'] . ' ' . $projet['chef_prenom']) ?></td>
                        <td><?= $projet['date_debut'] ?></td>
                        <td><?= $projet['date_fin_prevue'] ?></td>
                        <td><?= $projet['date_fin_reelle'] ?></td>
                        <td><?= $projet['statut'] ?></td>
                        <td>
                            <a href="edit-projet.php?id=<?= $projet['id_projet'] ?>" class="btn btn-primary btn-sm">Éditer</a>
                            <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')" href="../controllers/supprimecontrollerprojet.php?id=<?= $projet['id_projet'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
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
