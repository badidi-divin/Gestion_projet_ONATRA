<?php
include '../model/connexion.php';

$message = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du dossier manquant !");
}

$id = intval($_GET['id']);

// Récupérer le dossier à éditer
$stmt = $pdo->prepare("SELECT * FROM dossier WHERE id_dossier = :id");
$stmt->execute([':id' => $id]);
$dossier = $stmt->fetch();

if (!$dossier) {
    die("Dossier introuvable !");
}

// Récupérer la liste des commissariats
$commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC")->fetchAll();

if (isset($_POST['envoie'])) {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $etat = $_POST['etat'];
    $date_ouverture = $_POST['date_ouverture'];
    $date_cloture = $_POST['date_cloture'];
    $id_commissariat = $_POST['id_commissariat'];

    if (!empty($titre) && !empty($etat) && !empty($date_ouverture)) {
        $sql = "UPDATE dossier SET 
                    titre = :titre,
                    description = :description,
                    etat = :etat,
                    date_ouverture = :date_ouverture,
                    date_cloture = :date_cloture,
                    id_commissariat = :id_commissariat
                WHERE id_dossier = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':description' => $description,
            ':etat' => $etat,
            ':date_ouverture' => $date_ouverture,
            ':date_cloture' => $date_cloture ?: null,
            ':id_commissariat' => $id_commissariat ?: null,
            ':id' => $id
        ]);
        $message = "Le dossier a été mis à jour avec succès !";
        // Recharger le dossier mis à jour
        $stmt = $pdo->prepare("SELECT * FROM dossier WHERE id_dossier = :id");
        $stmt->execute([':id' => $id]);
        $dossier = $stmt->fetch();
    } else {
        $message = "Veuillez remplir les champs obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editer Dossier</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px; max-width:700px;">
    <h2>Editer le Dossier</h2>
    <?php if($message) { ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>

    <form action="" method="post">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre du dossier *</label>
            <input type="text" class="form-control" id="titre" name="titre" value="<?php echo htmlspecialchars($dossier['titre']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($dossier['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="etat" class="form-label">État *</label>
            <select class="form-control" id="etat" name="etat" required>
                <?php 
                $etats = ['En cours','Traité','Clos','Suspendu'];
                foreach($etats as $etat) {
                    $selected = ($dossier['etat'] == $etat) ? 'selected' : '';
                    echo "<option value=\"$etat\" $selected>$etat</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_ouverture" class="form-label">Date d'ouverture *</label>
            <input type="date" class="form-control" id="date_ouverture" name="date_ouverture" value="<?php echo $dossier['date_ouverture']; ?>" required>
        </div>

        <div class="mb-3">
            <label for="date_cloture" class="form-label">Date de clôture</label>
            <input type="date" class="form-control" id="date_cloture" name="date_cloture" value="<?php echo $dossier['date_cloture']; ?>">
        </div>

        <div class="mb-3">
            <label for="id_commissariat" class="form-label">Commissariat</label>
            <select class="form-control" id="id_commissariat" name="id_commissariat">
                <option value="">-- Aucun --</option>
                <?php foreach($commissariats as $c) {
                    $selected = ($dossier['id_commissariat'] == $c['id_commissariat']) ? 'selected' : '';
                    echo "<option value=\"{$c['id_commissariat']}\" $selected>{$c['nom']}</option>";
                } ?>
            </select>
        </div>

        <button type="submit" name="envoie" class="btn btn-primary">Mettre à jour</button>
        <a href="dossiers.php" class="btn btn-secondary">Retour à la liste</a>
    </form>
</div>
</body>
</html>
