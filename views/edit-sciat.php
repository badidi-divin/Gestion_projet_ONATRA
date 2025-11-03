<?php
include '../model/connexion.php';

$message = '';

// Récupération de l'ID du SCIAT à modifier
if (!isset($_GET['id'])) {
    header('Location: sciat.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer les infos existantes
$stmt = $pdo->prepare("SELECT * FROM sciat WHERE id = :id");
$stmt->execute([':id' => $id]);
$sciat = $stmt->fetch();

if (!$sciat) {
    header('Location: gestion-sciat.php');
    exit;
}

// Récupérer toutes les communes pour le menu déroulant
$communes = $pdo->query("SELECT id, nom FROM division_commune ORDER BY nom ASC")->fetchAll();

// Traitement du formulaire
if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $division_commune_id = intval($_POST['division_commune_id']);

    if (!empty($nom) && $division_commune_id > 0) {
        // Vérifier si un autre SCIAT a le même nom dans la même commune
        $check = $pdo->prepare("SELECT COUNT(*) FROM sciat WHERE nom = :nom AND division_communale_id = :division_id AND id != :id");
        $check->execute([
            ':nom' => $nom,
            ':division_id' => $division_commune_id,
            ':id' => $id
        ]);
        $count = $check->fetchColumn();

        if ($count > 0) {
            $message = "Un autre SCIAT avec ce nom existe déjà dans cette commune !";
        } else {
            // Mise à jour
            $update = $pdo->prepare("UPDATE sciat SET nom = :nom, division_communale_id = :division_id WHERE id = :id");
            $update->execute([
                ':nom' => $nom,
                ':division_id' => $division_commune_id,
                ':id' => $id
            ]);
            $message = "Le SCIAT a été mis à jour avec succès !";

            // Mettre à jour les valeurs pour l'affichage
            $sciat['nom'] = $nom;
            $sciat['division_communale_id'] = $division_commune_id;
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer un SCIAT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px">
        <h2>Éditer le SCIAT</h2>

        <?php if($message != ''): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du SCIAT</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($sciat['nom']); ?>">
            </div>

            <div class="mb-3">
                <label for="division_commune_id" class="form-label">Commune</label>
                <select class="form-select" id="division_commune_id" name="division_commune_id">
                    <option value="">-- Sélectionner la commune --</option>
                    <?php foreach($communes as $commune): ?>
                        <option value="<?php echo $commune['id']; ?>" <?php if($sciat['division_communale_id'] == $commune['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($commune['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" name="envoie">Mettre à jour</button>
            <a href="sciat.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
