<?php
include '../model/connexion.php';

$message = '';

// Récupérer l'ID du commissariat
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du commissariat manquant !");
}

$id = $_GET['id'];

// Récupérer les informations du commissariat
$stmt = $pdo->prepare("SELECT * FROM commissariat WHERE id_commissariat = :id");
$stmt->execute([':id' => $id]);
$commissariat = $stmt->fetch();

if (!$commissariat) {
    die("Commissariat non trouvé !");
}

// Récupérer tous les commissariats pour le select parent (sauf lui-même pour éviter boucle)
$parentStmt = $pdo->prepare("SELECT id_commissariat, nom FROM commissariat WHERE id_commissariat != :id ORDER BY nom ASC");
$parentStmt->execute([':id' => $id]);
$parents = $parentStmt->fetchAll();

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $type = $_POST['type'];
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

    if (!empty($nom) && !empty($type)) {
        // Vérifier si le nom existe déjà pour un autre commissariat
        $check = $pdo->prepare("SELECT * FROM commissariat WHERE nom = :nom AND id_commissariat != :id");
        $check->execute([':nom' => $nom, ':id' => $id]);
        if ($check->rowCount() > 0) {
            $message = "Erreur : un commissariat avec ce nom existe déjà.";
        } else {
            // Mise à jour
            $sql = "UPDATE commissariat 
                    SET nom = :nom, type = :type, parent_id = :parent_id
                    WHERE id_commissariat = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':type' => $type,
                ':parent_id' => $parent_id,
                ':id' => $id
            ]);
            $message = "Le commissariat a été mis à jour avec succès !";

            // Recharger les données
            $stmt = $pdo->prepare("SELECT * FROM commissariat WHERE id_commissariat = :id");
            $stmt->execute([':id' => $id]);
            $commissariat = $stmt->fetch();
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
    <title>Editer un Commissariat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px; max-width:600px;">
        <h2>Editer le Commissariat</h2>

        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom du Commissariat</label>
                <input type="text" class="form-control" id="nom" name="nom" 
                       value="<?php echo htmlspecialchars($commissariat['nom']); ?>"
                       <?php echo ($commissariat['type'] === 'General') ? 'readonly' : ''; ?> required>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-control" id="type" name="type" required <?php echo ($commissariat['type'] === 'General') ? 'disabled' : ''; ?>>
                    <option value="">-- Sélectionner le type --</option>
                    <option value="General" <?php echo ($commissariat['type']=='General')?'selected':''; ?>>Général</option>
                    <option value="Provincial" <?php echo ($commissariat['type']=='Provincial')?'selected':''; ?>>Provincial</option>
                    <option value="Urbain" <?php echo ($commissariat['type']=='Urbain')?'selected':''; ?>>Urbain</option>
                    <option value="Sciat" <?php echo ($commissariat['type']=='Sciat')?'selected':''; ?>>Sciat</option>
                    <option value="Sous-Sciat" <?php echo ($commissariat['type']=='Sous-Sciat')?'selected':''; ?>>Sous-Sciat</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="parent_id" class="form-label">Parent (optionnel)</label>
                <select class="form-control" id="parent_id" name="parent_id">
                    <option value="">-- Aucun --</option>
                    <?php foreach($parents as $parent) { ?>
                        <option value="<?php echo $parent['id_commissariat']; ?>"
                            <?php echo ($commissariat['parent_id'] == $parent['id_commissariat'])?'selected':''; ?>>
                            <?php echo htmlspecialchars($parent['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" name="envoie" class="btn btn-success">Mettre à jour</button>
            <a href="commissariat.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
