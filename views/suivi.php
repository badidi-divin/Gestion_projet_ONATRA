<?php
include '../model/connexion.php';

// Requête pour récupérer les suivis avec tâche et auteur
$requete = "
    SELECT s.id_suivi, s.commentaire, s.pourcentage, s.date_suivi,
           t.titre AS tache_titre,
           e.nom AS auteur_nom, e.prenom AS auteur_prenom
    FROM suivis s
    LEFT JOIN taches t ON s.id_tache = t.id_tache
    LEFT JOIN employes e ON s.auteur = e.id_employe
    ORDER BY s.date_suivi DESC
";
$stmt = $pdo->query($requete);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Suivi des Tâches</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
  body { padding-top: 80px; }
</style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Suivi des Tâches</h2>
    <div>
        <a href="ajout-suivi.php" class="btn btn-success me-2">Ajouter</a>
        <a href="imprime-suivi.php" class="btn btn-primary">Imprimer</a>
    </div>
</div>


    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tâche</th>
                    <th>Commentaire</th>
                    <th>Pourcentage (%)</th>
                    <th>Date du suivi</th>
                    <th>Auteur</th>
                    <th>Actions</th>
                
                </tr>
            </thead>
            <tbody>
                <?php while($suivi = $stmt->fetch()){ ?>
                    <tr>
                        <td><?= $suivi['id_suivi'] ?></td>
                        <td><?= htmlspecialchars($suivi['tache_titre']) ?></td>
                        <td><?= htmlspecialchars($suivi['commentaire']) ?></td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: <?= $suivi['pourcentage'] ?>%;" 
                                     aria-valuenow="<?= $suivi['pourcentage'] ?>" 
                                     aria-valuemin="0" aria-valuemax="100">
                                    <?= $suivi['pourcentage'] ?>%
                                </div>
                            </div>
                        </td>
                        <td><?= $suivi['date_suivi'] ?></td>
                        <td><?= htmlspecialchars($suivi['auteur_prenom'] . ' ' . $suivi['auteur_nom']) ?></td>
                        <td>
                            <a href="edit-suivie.php?id=<?=  $suivi['id_suivi']; ?>" class="btn btn-primary btn-sm">Editer</a>
                            <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollersuivie.php?id=<?=  $suivi['id_suivi']; ?>" class="btn btn-danger btn-sm">Supprimer</a>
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
