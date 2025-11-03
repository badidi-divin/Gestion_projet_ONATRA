<?php
include '../model/connexion.php';

// Recherche des utilisateurs
$requete = "SELECT * FROM utilisateurs";

if (isset($_GET['envoierech'])) {
    $rech = $_GET['rech'];
    $requete .= " WHERE nom_utilisateur LIKE :rech OR prenom LIKE :rech OR nom LIKE :rech OR role LIKE :rech";
    $requete .= " ORDER BY nom_utilisateur ASC";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([':rech' => "%$rech%"]);
} else {
    $requete .= " ORDER BY nom_utilisateur ASC";
    $stmt = $pdo->query($requete);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression des Utilisateurs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
        thead { background-color: #002B5B; color: white; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        h2 { margin-top: 20px; }
    </style>
</head>
<body class="p-3">

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <h2>Liste des Utilisateurs</h2>
            <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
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
                        </tr>
                    <?php } ?>
                    <?php if($stmt->rowCount() == 0): ?>
                        <tr><td colspan="10" class="text-center text-muted">Aucun utilisateur trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
