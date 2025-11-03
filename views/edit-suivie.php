<?php
include '../model/connexion.php';

// Vérifier si l'ID est passé en paramètre
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: suivi.php");
    exit;
}

$id_suivi = intval($_GET['id']);

// Récupérer les détails du suivi
$stmt = $pdo->prepare("SELECT * FROM suivis WHERE id_suivi = :id");
$stmt->execute([':id' => $id_suivi]);
$suivi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$suivi) {
    echo "Suivi introuvable.";
    exit;
}

// Récupérer la liste des tâches et employés pour les dropdowns
$tasks = $pdo->query("SELECT id_tache, titre FROM taches ORDER BY titre ASC")->fetchAll(PDO::FETCH_ASSOC);
$employees = $pdo->query("SELECT id_employe, CONCAT(prenom, ' ', nom) AS nom_complet FROM employes ORDER BY prenom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if (isset($_POST['modifier'])) {
    $id_tache = $_POST['id_tache'];
    $auteur = $_POST['auteur'];
    $commentaire = $_POST['commentaire'];
    $pourcentage = $_POST['pourcentage'];

    $update = $pdo->prepare("UPDATE suivis SET id_tache = :id_tache, auteur = :auteur, commentaire = :commentaire, pourcentage = :pourcentage WHERE id_suivi = :id");
    $update->execute([
        ':id_tache' => $id_tache,
        ':auteur' => $auteur,
        ':commentaire' => $commentaire,
        ':pourcentage' => $pourcentage,
        ':id' => $id_suivi
    ]);

    header("Location: suivi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Suivi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px;">
    <h2>Modifier le suivi #<?= $suivi['id_suivi'] ?></h2>
    <form action="" method="post">
        <div class="mb-3">
            <label for="id_tache" class="form-label">Tâche</label>
            <select class="form-select" name="id_tache" id="id_tache" required>
                <?php foreach($tasks as $task): ?>
                    <option value="<?= $task['id_tache'] ?>" <?= $task['id_tache'] == $suivi['id_tache'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($task['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="auteur" class="form-label">Auteur</label>
            <select class="form-select" name="auteur" id="auteur" required>
                <?php foreach($employees as $emp): ?>
                    <option value="<?= $emp['id_employe'] ?>" <?= $emp['id_employe'] == $suivi['auteur'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($emp['nom_complet']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="commentaire" class="form-label">Commentaire</label>
            <textarea class="form-control" name="commentaire" id="commentaire" rows="4" required><?= htmlspecialchars($suivi['commentaire']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="pourcentage" class="form-label">Pourcentage (%)</label>
            <input type="number" class="form-control" name="pourcentage" id="pourcentage" min="0" max="100" value="<?= $suivi['pourcentage'] ?>" required>
        </div>

        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
        <a href="suivi.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
