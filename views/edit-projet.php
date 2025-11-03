<?php
include '../model/connexion.php';

if (!isset($_GET['id'])) {
    header("Location: projets.php");
    exit;
}

$id = $_GET['id'];

// Récupération du projet
$stmt = $pdo->prepare("SELECT * FROM projets WHERE id_projet = :id");
$stmt->execute([':id' => $id]);
$projet = $stmt->fetch();

if (!$projet) {
    echo "Projet introuvable.";
    exit;
}

// Récupération des chefs de projet disponibles
$chefs = $pdo->query("SELECT id_employe, nom, prenom FROM employes ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Gestion du formulaire
if (isset($_POST['envoie'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $chef_projet = $_POST['chef_projet'];
    $date_debut = $_POST['date_debut'];
    $date_fin_prevue = $_POST['date_fin_prevue'];
    $date_fin_reelle = $_POST['date_fin_reelle'];
    $statut = $_POST['statut'];

    $requete = "UPDATE projets 
                SET titre = :titre, description = :description, chef_projet = :chef_projet, 
                    date_debut = :date_debut, date_fin_prevue = :date_fin_prevue, date_fin_reelle = :date_fin_reelle, statut = :statut 
                WHERE id_projet = :id";
    $stmt = $pdo->prepare($requete);
    $stmt->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':chef_projet' => $chef_projet,
        ':date_debut' => $date_debut,
        ':date_fin_prevue' => $date_fin_prevue,
        ':date_fin_reelle' => $date_fin_reelle,
        ':statut' => $statut,
        ':id' => $id
    ]);

    header("Location: projets.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Projet</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px">
    <h2 class="mb-4">Modifier le Projet : <?= htmlspecialchars($projet['titre']); ?></h2>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($projet['titre']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($projet['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Chef de Projet</label>
            <select name="chef_projet" class="form-select">
                <option value="">-- Sélectionner --</option>
                <?php foreach($chefs as $chef): ?>
                    <option value="<?= $chef['id_employe']; ?>" <?= $projet['chef_projet'] == $chef['id_employe'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($chef['nom'] . ' ' . $chef['prenom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label class="form-label">Date Début</label>
                <input type="date" name="date_debut" class="form-control" value="<?= $projet['date_debut']; ?>" required>
            </div>
            <div class="mb-3 col-md-4">
                <label class="form-label">Date Fin Prévue</label>
                <input type="date" name="date_fin_prevue" class="form-control" value="<?= $projet['date_fin_prevue']; ?>">
            </div>
            <div class="mb-3 col-md-4">
                <label class="form-label">Date Fin Réelle</label>
                <input type="date" name="date_fin_reelle" class="form-control" value="<?= $projet['date_fin_reelle']; ?>">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
                <?php
                $statuts = ['En attente','En cours','Terminé','Suspendu'];
                foreach($statuts as $s):
                ?>
                    <option value="<?= $s; ?>" <?= $projet['statut'] == $s ? 'selected' : ''; ?>><?= $s; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="envoie" class="btn btn-primary">Enregistrer les Modifications</button>
        <a href="projets.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
