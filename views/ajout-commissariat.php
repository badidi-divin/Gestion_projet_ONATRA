<?php
include '../model/connexion.php';

$message = '';

// Récupérer tous les commissariats pour le select parent
$parentStmt = $pdo->query("SELECT id_commissariat, nom FROM commissariat ORDER BY nom ASC");
$parents = $parentStmt->fetchAll();

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $type = $_POST['type'];
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

    if (!empty($nom) && !empty($type)) {
        // Vérifier si le commissariat existe déjà
        $check = $pdo->prepare("SELECT * FROM commissariat WHERE nom = :nom");
        $check->execute([':nom' => $nom]);
        if ($check->rowCount() > 0) {
            $message = "Erreur : un commissariat avec ce nom existe déjà.";
        } else {
            // Insertion
            $sql = "INSERT INTO commissariat (nom, type, parent_id) 
                    VALUES (:nom, :type, :parent_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':type' => $type,
                ':parent_id' => $parent_id
            ]);
            $message = "Le commissariat a été ajouté avec succès !";
        }
    } else {
        $message = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Commissariat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px; max-width:600px;">
        <h2>Ajouter un Commissariat</h2>

        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du Commissariat</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="">-- Sélectionner le type --</option>
                    <option value="General">Général</option>
                    <option value="Provincial">Provincial</option>
                    <option value="Urbain">Urbain</option>
                    <option value="Sciat">Sciat</option>
                    <option value="Sous-Sciat">Sous-Sciat</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="parent_id" class="form-label">Parent (optionnel)</label>
                <select class="form-control" id="parent_id" name="parent_id">
                    <option value="">-- Aucun --</option>
                    <?php foreach($parents as $parent) { ?>
                        <option value="<?php echo $parent['id_commissariat']; ?>">
                            <?php echo htmlspecialchars($parent['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
            <a href="commissariat.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
