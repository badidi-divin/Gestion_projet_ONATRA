<?php
// Connexion à la base de données
include '../model/connexion.php';

$message = '';

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $dates = date('Y-m-d'); // Date actuelle pour l'enregistrement

    if (!empty($nom)) {
        // Vérifier si le nom existe déjà
        $check = $pdo->prepare("SELECT COUNT(*) FROM division_commune WHERE nom = :nom");
        $check->execute([':nom' => $nom]);
        $count = $check->fetchColumn();

        if ($count > 0) {
            $message = "Cette commune existe déjà !";
        } else {
            // Insertion dans la table division_commune
            $sql = "INSERT INTO division_commune (nom, dates) VALUES (:nom, :dates)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':dates' => $dates
            ]);
            $message = "La division communale a été ajoutée avec succès !";
        }
    } else {
        $message = "Le champ nom ne peut pas être vide.";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une division communale</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px">
        <h2>Ajouter une division communale</h2>

        <?php if($message != ''): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la division communale</label>
                <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrer le nom de la commune">
            </div>
            <button type="submit" class="btn btn-success" name="envoie">Ajouter</button>
            <a href="div-com.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
