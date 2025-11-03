<?php
include '../model/connexion.php';

// Récupération des projets et employés pour les listes déroulantes
$projets = $pdo->query("SELECT id_projet, titre FROM projets ORDER BY titre ASC")->fetchAll();
$employes = $pdo->query("SELECT id_employe, nom, prenom FROM employes ORDER BY nom ASC")->fetchAll();

// Traitement du formulaire
if (isset($_POST['ajouter'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $id_projet = $_POST['id_projet'];
    $responsable = $_POST['responsable'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $progression = $_POST['progression'];
    $statut = $_POST['statut'];

    $stmt = $pdo->prepare("INSERT INTO taches (id_projet, titre, description, responsable, date_debut, date_fin, progression, statut)
                           VALUES (:id_projet, :titre, :description, :responsable, :date_debut, :date_fin, :progression, :statut)");
    $stmt->execute([
        ':id_projet' => $id_projet,
        ':titre' => $titre,
        ':description' => $description,
        ':responsable' => $responsable,
        ':date_debut' => $date_debut,
        ':date_fin' => $date_fin,
        ':progression' => $progression,
        ':statut' => $statut
    ]);

    header("Location: taches.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Tâche</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
    <h2>Ajouter une Tâche</h2>
    <form action="" method="post">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" name="titre" id="titre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="id_projet" class="form-label">Projet</label>
            <select name="id_projet" id="id_projet" class="form-select" required>
                <option value="">-- Choisir un projet --</option>
                <?php foreach($projets as $projet): ?>
                    <option value="<?= $projet['id_projet'] ?>"><?= htmlspecialchars($projet['titre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="responsable" class="form-label">Responsable</label>
            <select name="responsable" id="responsable" class="form-select" required>
                <option value="">-- Choisir un responsable --</option>
                <?php foreach($employes as $employe): ?>
                    <option value="<?= $employe['id_employe'] ?>"><?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date de fin</label>
            <input type="date" name="date_fin" id="date_fin" class="form-control">
        </div>

        <div class="mb-3">
            <label for="progression" class="form-label">Progression (%)</label>
            <input type="number" name="progression" id="progression" class="form-control" min="0" max="100" value="0">
        </div>

        <div class="mb-3">
            <label for="statut" class="form-label">Statut</label>
            <select name="statut" id="statut" class="form-select">
                <option value="Non démarrée">Non démarrée</option>
                <option value="En cours">En cours</option>
                <option value="Terminée">Terminée</option>
                <option value="En retard">En retard</option>
            </select>
        </div>

        <button type="submit" name="ajouter" class="btn btn-success">Ajouter</button>
        <a href="taches.php" class="btn btn-secondary">Retour</a>
    </form>
</div>
</body>
</html>
