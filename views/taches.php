<?php
include '../model/connexion.php';

// Gestion de la recherche
$requete = "SELECT t.*, p.titre AS projet_titre, e.nom AS responsable_nom, e.prenom AS responsable_prenom
            FROM taches t
            LEFT JOIN projets p ON t.id_projet = p.id_projet
            LEFT JOIN employes e ON t.responsable = e.id_employe";

if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete .= " WHERE t.titre LIKE :rech OR p.titre LIKE :rech OR e.nom LIKE :rech OR e.prenom LIKE :rech";
    $requete .= " ORDER BY t.date_debut ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete .= " ORDER BY t.date_debut ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Tâches</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container-fluid">
    <form action="" method="get" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" class="form-control" name="rech" placeholder="Recherche tâche, projet ou responsable" 
                       value="<?= isset($rech) ? htmlspecialchars($rech) : '' ?>">
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
                <a href="ajout-tache.php" class="btn btn-success">Ajouter</a>
                <a href="imprime-taches.php" class="btn btn-primary">Imprimer</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Projet</th>
                    <th>Responsable</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Progression (%)</th>
                    <th>Statut</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($tache = $stmt->fetch()){ ?>
                    <tr>
                        <td><?= $tache['id_tache'] ?></td>
                        <td><?= htmlspecialchars($tache['titre']) ?></td>
                        <td><?= htmlspecialchars($tache['description']) ?></td>
                        <td><?= htmlspecialchars($tache['projet_titre']) ?></td>
                        <td><?= htmlspecialchars($tache['responsable_nom'] . ' ' . $tache['responsable_prenom']) ?></td>
                        <td><?= $tache['date_debut'] ?></td>
                        <td><?= $tache['date_fin'] ?></td>
                        <td><?= $tache['progression'] ?></td>
                        <td><?= $tache['statut'] ?></td>
                        <td>
                            <a href="edit-tache.php?id=<?= $tache['id_tache'] ?>" class="btn btn-primary btn-sm">Editer</a>
                            <a href="../controllers/supprimecontrollertache.php?id=<?= $tache['id_tache'] ?>" onclick="return confirm('Etes-vous sûr?')" class="btn btn-danger btn-sm">Supprimer</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
