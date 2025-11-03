<?php
include '../model/connexion.php';

$message = '';

// Récupérer toutes les communes pour le menu déroulant
$communes = $pdo->query("SELECT id, nom FROM division_commune ORDER BY nom ASC")->fetchAll();

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $division_commune_id = intval($_POST['division_commune_id']);

    if (!empty($nom) && $division_commune_id > 0) {
        // Vérifier si le SCIAT existe déjà dans cette commune
        $check = $pdo->prepare("SELECT COUNT(*) FROM sciat WHERE nom = :nom AND division_communale_id = :division_id");
        $check->execute([
            ':nom' => $nom,
            ':division_id' => $division_commune_id
        ]);
        $count = $check->fetchColumn();

        if ($count > 0) {
            $message = "Un SCIAT avec ce nom existe déjà dans cette commune !";
        } else {
            // Insertion dans la table sciat
            $stmt = $pdo->prepare("INSERT INTO sciat (nom, division_communale_id) VALUES (:nom, :division_id)");
            $stmt->execute([
                ':nom' => $nom,
                ':division_id' => $division_commune_id
            ]);
            $message = "Le SCIAT a été ajouté avec succès !";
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
    <title>Ajouter un SCIAT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px">
        <h2>Ajouter un SCIAT</h2>

        <?php if($message != ''): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du SCIAT</label>
                <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrer le nom du SCIAT">
            </div>

            <div class="mb-3">
                <label for="division_commune_id" class="form-label">Commune</label>
                <select class="form-select" id="division_commune_id" name="division_commune_id">
                    <option value="">-- Sélectionner division Communale --</option>
                    <?php foreach($communes as $commune): ?>
                        <option value="<?php echo $commune['id']; ?>"><?php echo htmlspecialchars($commune['nom']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success" name="envoie">Ajouter</button>
            <a href="sciat.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
