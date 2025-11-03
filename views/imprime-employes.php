<?php
include '../model/connexion.php';

// Recherche des employés
$requete = "SELECT * FROM employes";

if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete .= " WHERE nom LIKE :rech OR prenom LIKE :rech OR poste LIKE :rech";
    $requete .= " ORDER BY nom ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete .= " ORDER BY nom ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Employés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        body { padding: 20px; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="d-flex justify-content-between no-print mb-3">
            <h2>Liste des Employés</h2>
            <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-bordered table-striped">
                <thead style="background-color: black; color: white;">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Poste</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date d'embauche</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($employe = $stmt->fetch()) { ?>
                        <tr>
                            <td><?= $employe['id_employe']; ?></td>
                            <td><?= htmlspecialchars($employe['nom']); ?></td>
                            <td><?= htmlspecialchars($employe['prenom']); ?></td>
                            <td><?= htmlspecialchars($employe['poste']); ?></td>
                            <td><?= htmlspecialchars($employe['email']); ?></td>
                            <td><?= htmlspecialchars($employe['telephone']); ?></td>
                            <td><?= $employe['date_embauche']; ?></td>
                            <td><?= $employe['statut']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
