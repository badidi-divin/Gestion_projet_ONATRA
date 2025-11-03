<?php
include '../model/connexion.php';

// Récupérer la liste des projets pour le select
$projets = $pdo->query("SELECT id_projet, titre FROM projets ORDER BY titre ASC")->fetchAll();

if (isset($_POST['envoie'])) {
    $id_projet = $_POST['id_projet'] ?: null; // peut être null
    $type = $_POST['type'];
    $designation = $_POST['designation'];
    $quantite = $_POST['quantite'];
    $cout_unitaire = $_POST['cout_unitaire'];
    $date_allocation = $_POST['date_allocation'];

    $sql = "INSERT INTO ressources (id_projet, type, designation, quantite, cout_unitaire, date_allocation) 
            VALUES (:id_projet, :type, :designation, :quantite, :cout_unitaire, :date_allocation)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_projet' => $id_projet,
        ':type' => $type,
        ':designation' => $designation,
        ':quantite' => $quantite,
        ':cout_unitaire' => $cout_unitaire,
        ':date_allocation' => $date_allocation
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
<title>Ajouter Ressource</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px; max-width:800px">
    <h2 class="mb-4">Ajouter une Ressource</h2>
    <form method="post">
        <div class="mb-3">
            <label for="id_projet" class="form-label">Projet</label>
            <select class="form-select" name="id_projet" id="id_projet">
                <option value="">-- Aucun --</option>
                <?php foreach($projets as $projet): ?>
                    <option value="<?= $projet['id_projet']; ?>"><?= htmlspecialchars($projet['titre']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" name="type" id="type" required>
                <option value="Matériel">Matériel</option>
                <option value="Humain">Humain</option>
                <option value="Financier">Financier</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="designation" class="form-label">Désignation</label>
            <input type="text" class="form-control" name="designation" id="designation" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" step="0.01" class="form-control" name="quantite" id="quantite">
        </div>

        <div class="mb-3">
            <label for="cout_unitaire" class="form-label">Coût unitaire($)</label>
            <input type="number" step="0.01" class="form-control" name="cout_unitaire" id="cout_unitaire">
        </div>

        <div class="mb-3">
            <label for="date_allocation" class="form-label">Date d'allocation</label>
            <input type="date" class="form-control" name="date_allocation" id="date_allocation" required>
        </div>

        <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
        <a href="ressources.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
