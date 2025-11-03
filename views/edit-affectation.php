<?php
include '../model/connexion.php';

$message = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Affectation non spécifiée.");
}

// Récupérer l'affectation existante
$stmt = $pdo->prepare("SELECT * FROM affectation WHERE id = :id");
$stmt->execute([':id' => $id]);
$affectation = $stmt->fetch();

if (!$affectation) {
    die("Affectation introuvable.");
}

// Récupérer la liste des policiers
$policiers = $pdo->query("SELECT id, nom, prenom FROM policier ORDER BY nom ASC")->fetchAll();

// Récupérer la liste des commissariats
$commissariats = $pdo->query("SELECT id_commissariat, nom FROM commissariat ORDER BY nom ASC")->fetchAll();

// Traitement du formulaire
if (isset($_POST['envoie'])) {
    $policier_id = $_POST['policier_id'];
    $commissariat_id = $_POST['commissariat_id'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'] ?: null;

    if (!empty($policier_id) && !empty($commissariat_id) && !empty($date_debut)) {
        $update = $pdo->prepare("UPDATE affectation 
                                 SET policier_id = :policier_id,
                                     commissariat_id = :commissariat_id,
                                     date_debut = :date_debut,
                                     date_fin = :date_fin
                                 WHERE id = :id");
        $update->execute([
            ':policier_id' => $policier_id,
            ':commissariat_id' => $commissariat_id,
            ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':id' => $id
        ]);
        $message = "L'affectation a été mise à jour avec succès !";

        // Rafraîchir les données
        $stmt = $pdo->prepare("SELECT * FROM affectation WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $affectation = $stmt->fetch();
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
    <title>Modifier Affectation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px; max-width:600px;">
    <h2>Modifier Affectation</h2>

    <?php if($message) { ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>

    <form action="" method="post">
        <div class="mb-3">
            <label for="policier_id" class="form-label">Policier</label>
            <select class="form-control" id="policier_id" name="policier_id" required>
                <option value="">-- Sélectionner un policier --</option>
                <?php foreach($policiers as $policier) { ?>
                    <option value="<?php echo $policier['id']; ?>" <?php if($policier['id'] == $affectation['policier_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($policier['nom'].' '.$policier['prenom']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="commissariat_id" class="form-label">Commissariat</label>
            <select class="form-control" id="commissariat_id" name="commissariat_id" required>
                <option value="">-- Sélectionner un commissariat --</option>
                <?php foreach($commissariats as $commissariat) { ?>
                    <option value="<?php echo $commissariat['id_commissariat']; ?>" <?php if($commissariat['id_commissariat'] == $affectation['commissariat_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($commissariat['nom']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date de début</label>
            <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($affectation['date_debut']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date de fin</label>
            <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($affectation['date_fin']); ?>">
        </div>

        <button type="submit" name="envoie" class="btn btn-success">Mettre à jour</button>
        <a href="affectation.php" class="btn btn-secondary">Retour à la liste</a>
    </form>
</div>
</body>
</html>
