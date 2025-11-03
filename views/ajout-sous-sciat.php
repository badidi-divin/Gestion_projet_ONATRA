<?php
include '../model/connexion.php';

$message = '';

// Récupérer tous les SCIAT pour le menu déroulant
$sciats = $pdo->query("SELECT id, nom FROM sciat ORDER BY nom ASC")->fetchAll();

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $sciat_id = intval($_POST['sciat_id']);

    if (!empty($nom) && $sciat_id > 0) {
        // Vérifier si le Sous-SCIAT existe déjà dans ce SCIAT
        $check = $pdo->prepare("SELECT COUNT(*) FROM sous_sciat WHERE nom = :nom AND sciat_id = :sciat_id");
        $check->execute([
            ':nom' => $nom,
            ':sciat_id' => $sciat_id
        ]);
        $count = $check->fetchColumn();

        if ($count > 0) {
            $message = "Un Sous-SCIAT avec ce nom existe déjà dans ce SCIAT !";
        } else {
            // Insertion dans la table sous_sciat
            $stmt = $pdo->prepare("INSERT INTO sous_sciat (nom, sciat_id) VALUES (:nom, :sciat_id)");
            $stmt->execute([
                ':nom' => $nom,
                ':sciat_id' => $sciat_id
            ]);
            $message = "Le Sous-SCIAT a été ajouté avec succès !";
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
    <title>Ajouter un Sous-SCIAT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px">
        <h2>Ajouter un Sous-SCIAT</h2>

        <?php if($message != ''): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du Sous-SCIAT</label>
                <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrer le nom du Sous-SCIAT">
            </div>

            <div class="mb-3">
                <label for="sciat_id" class="form-label">SCIAT Parent</label>
                <select class="form-select" id="sciat_id" name="sciat_id">
                    <option value="">-- Sélectionner le SCIAT --</option>
                    <?php foreach($sciats as $sciat): ?>
                        <option value="<?php echo $sciat['id']; ?>"><?php echo htmlspecialchars($sciat['nom']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success" name="envoie">Ajouter</button>
            <a href="sous-sciat.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
