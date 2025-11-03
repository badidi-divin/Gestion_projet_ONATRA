<?php
include '../model/connexion.php';

// Récupérer les ressources avec le nom du projet
$requete = "SELECT r.*, p.titre AS projet_titre 
            FROM ressources r
            LEFT JOIN projets p ON r.id_projet = p.id_projet";

if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete .= " WHERE r.designation LIKE :rech OR p.titre LIKE :rech 
                  ORDER BY r.date_allocation DESC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete .= " ORDER BY r.date_allocation DESC";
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
<style>
    @media print {
        .no-print { display: none; }
    }
    table {
        font-size: 0.9rem;
    }
</style>
</head>
<body>
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between no-print mb-3">
        <h2>Liste des Ressources</h2>
        <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
    </div>

    <form method="get" class="no-print mb-3">
        <div class="input-group">
            <input type="text" name="rech" class="form-control" placeholder="Recherche par désignation ou projet..." value="<?php if(isset($rech)) echo htmlspecialchars($rech); ?>">
            <button class="btn btn-danger" type="submit" name="envoierech">Rechercher</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead style="background-color:black; color:white;">
                <tr>
                    <th>ID</th>
                    <th>Projet</th>
                    <th>Type</th>
                    <th>Désignation</th>
                    <th>Quantité</th>
                    <th>Coût unitaire</th>
                    <th>Date allocation</th>
                </tr>
            </thead>
            <tbody>
                <?php while($ressource = $stmt->fetch()): ?>
                    <tr>
                        <td><?= $ressource['id_ressource']; ?></td>
                        <td><?= htmlspecialchars($ressource['projet_titre']); ?></td>
                        <td><?= htmlspecialchars($ressource['type']); ?></td>
                        <td><?= htmlspecialchars($ressource['designation']); ?></td>
                        <td><?= htmlspecialchars($ressource['quantite']); ?></td>
                        <td><?= htmlspecialchars($ressource['cout_unitaire']); ?></td>
                        <td><?= htmlspecialchars($ressource['date_allocation']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
