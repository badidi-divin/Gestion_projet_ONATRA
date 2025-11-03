<?php
include '../model/connexion.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    header("Location: ressources.php");
    exit;
}

$id = $_GET['id'];

// Récupérer la ressource
$stmt = $pdo->prepare("SELECT * FROM ressources WHERE id_ressource = :id");
$stmt->execute([':id' => $id]);
$ressource = $stmt->fetch();

if (!$ressource) {
    die("Ressource non trouvée !");
}

// Récupérer la liste des projets pour le select
$projets = $pdo->query("SELECT id_projet, titre FROM projets ORDER BY titre ASC")->fetchAll();

// Traitement du formulaire
if (isset($_POST['update'])) {
    $id_projet = $_POST['id_projet'] ?: null;
    $type = $_POST['type'];
    $designation = $_POST['designation'];
    $quantite = $_POST['quantite'];
    $cout_unitaire = $_POST['cout_unitaire'];
    $date_allocation = $_POST['date_allocation'];

    $updateStmt = $pdo->prepare("UPDATE ressources SET 
        id_projet = :id_projet,
        type = :type,
        designation = :designation,
        quantite = :quantite,
        cout_unitaire = :cout_unitaire,
        date_allocation = :date_allocation
        WHERE id_ressource = :id");

    $updateStmt->execute([
        ':id_projet' => $id_projet,
        ':type' => $type,
        ':designation' => $designation,
        ':quantite' => $quantite,
        ':cout_unitaire' => $cout_unitaire,
        ':date_allocation' => $date_allocation,
        ':id' => $id
    ]);

    header("Location: ressources.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Ressource</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Modifier la Ressource #<?= $ressource['id_ressource']; ?></h2>
    <form method="post">
        <div class="mb-3">
            <label for="id_projet" class="form-label">Projet</label>
            <select name="id_projet" id="id_projet" class="form-select">
                <option value="">-- Sélectionner un projet --</option>
                <?php foreach($projets as $projet): ?>
                    <option value="<?= $projet['id_projet']; ?>" <?= ($ressource['id_projet'] == $projet['id_projet']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($projet['titre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="Matériel" <?= $ressource['type'] == 'Matériel' ? 'selected' : ''; ?>>Matériel</option>
                <option value="Humain" <?= $ressource['type'] == 'Humain' ? 'selected' : ''; ?>>Humain</option>
                <option value="Financier" <?= $ressource['type'] == 'Financier' ? 'selected' : ''; ?>>Financier</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="designation" class="form-label">Désignation</label>
            <input type="text" name="designation" id="designation" class="form-control" value="<?= htmlspecialchars($ressource['designation']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" step="0.01" name="quantite" id="quantite" class="form-control" value="<?= htmlspecialchars($ressource['quantite']); ?>">
        </div>

        <div class="mb-3">
            <label for="cout_unitaire" class="form-label">Coût unitaire</label>
            <input type="number" step="0.01" name="cout_unitaire" id="cout_unitaire" class="form-control" value="<?= htmlspecialchars($ressource['cout_unitaire']); ?>">
        </div>

        <div class="mb-3">
            <label for="date_allocation" class="form-label">Date d'allocation</label>
            <input type="date" name="date_allocation" id="date_allocation" class="form-control" value="<?= htmlspecialchars($ressource['date_allocation']); ?>">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Mettre à jour</button>
        <a href="ressources.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
