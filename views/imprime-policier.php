<?php
include '../model/connexion.php';

// Récupérer tous les policiers
$req = $pdo->query("SELECT * FROM policier ORDER BY nom, prenom");
$policiers = $req->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Policiers - Impression</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
        }
        th {
            background-color: #000;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container" style="margin-top:50px;">
        <h2 class="mb-4">Liste des Policiers</h2>
        <button onclick="window.print()" class="btn btn-primary mb-3 no-print">Imprimer</button>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Matricule</th>
                    <th>Grade</th>
                    <th>Date de recrutement</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($policiers as $p) { ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['nom']); ?></td>
                    <td><?php echo htmlspecialchars($p['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($p['matricule']); ?></td>
                    <td><?php echo htmlspecialchars($p['grade']); ?></td>
                    <td><?php echo $p['date_recrutement']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
