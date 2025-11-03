<?php
include '../model/connexion.php';

// Récupération des tâches pour le select
$taches = $pdo->query("SELECT id_tache, titre FROM taches ORDER BY titre ASC")->fetchAll(PDO::FETCH_ASSOC);

// Récupération des employés pour le select (auteurs)
$employes = $pdo->query("SELECT id_employe, CONCAT(prenom, ' ', nom) AS nom_complet FROM employes ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if (isset($_POST['ajouter'])) {
    $id_tache = $_POST['id_tache'];
    $auteur = $_POST['auteur'];
    $commentaire = $_POST['commentaire'];
    $pourcentage = $_POST['pourcentage'];

    $stmt = $pdo->prepare("INSERT INTO suivis (id_tache, commentaire, pourcentage, auteur) VALUES (:id_tache, :commentaire, :pourcentage, :auteur)");
    $stmt->execute([
        ':id_tache' => $id_tache,
        ':commentaire' => $commentaire,
        ':pourcentage' => $pourcentage,
        ':auteur' => $auteur
    ]);

    header("Location: suivi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un suivi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px">
    <h2>Ajouter un Suivi</h2>
    <form action="" method="post">
        <div class="mb-3">
            <label for="id_tache" class="form-label">Tâche</label>
            <select name="id_tache" id="id_tache" class="form-select" required>
                <option value="">-- Sélectionner une tâche --</option>
                <?php foreach($taches as $tache): ?>
                    <option value="<?= $tache['id_tache'] ?>"><?= htmlspecialchars($tache['titre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="auteur" class="form-label">Auteur</label>
            <select name="auteur" id="auteur" class="form-select" required>
                <option value="">-- Sélectionner un employé --</option>
                <?php foreach($employes as $emp): ?>
                    <option value="<?= $emp['id_employe'] ?>"><?= htmlspecialchars($emp['nom_complet']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="commentaire" class="form-label">Commentaire</label>
            <textarea name="commentaire" id="commentaire" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="pourcentage" class="form-label">Pourcentage (%)</label>
            <input type="number" name="pourcentage" id="pourcentage" class="form-control" min="0" max="100" required>
        </div>

        <button type="submit" name="ajouter" class="btn btn-success">Ajouter</button>
        <a href="suivi.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

</body>
</html>
