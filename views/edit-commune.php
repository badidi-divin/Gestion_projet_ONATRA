<?php
// Connexion à la base de données
include '../model/connexion.php';

$message = '';

// Récupération de l'ID de la commune à modifier
if (!isset($_GET['id'])) {
    header('Location: gestion-communes.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer les infos existantes
$stmt = $pdo->prepare("SELECT * FROM division_commune WHERE id = :id");
$stmt->execute([':id' => $id]);
$commune = $stmt->fetch();

if (!$commune) {
    header('Location: gestion-communes.php');
    exit;
}

// Traitement du formulaire
if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);

    if (!empty($nom)) {
        // Vérifier si un autre enregistrement a le même nom
        $check = $pdo->prepare("SELECT COUNT(*) FROM division_commune WHERE nom = :nom AND id != :id");
        $check->execute([
            ':nom' => $nom,
            ':id' => $id
        ]);
        $count = $check->fetchColumn();

        if ($count > 0) {
            $message = "Une autre commune porte déjà ce nom !";
        } else {
            // Mise à jour
            $update = $pdo->prepare("UPDATE division_commune SET nom = :nom WHERE id = :id");
            $update->execute([
                ':nom' => $nom,
                ':id' => $id
            ]);
            $message = "La commune a été mise à jour avec succès !";

            // Mettre à jour la variable $commune pour refléter les changements
            $commune['nom'] = $nom;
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
    <title>Éditer une division communale</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px">
        <h2>Éditer la division communale</h2>

        <?php if($message != ''): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la commune</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($commune['nom']); ?>">
            </div>
            <button type="submit" class="btn btn-primary" name="envoie">Mettre à jour</button>
            <a href="div-com.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
