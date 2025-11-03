<?php
include '../model/connexion.php';

// Vérification de l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: taches.php");
    exit;
}

$id_tache = intval($_GET['id']);

// Récupérer la tâche
$requete = "SELECT * FROM taches WHERE id_tache = :id";
$stmt = $pdo->prepare($requete);
$stmt->execute([':id' => $id_tache]);
$tache = $stmt->fetch();

if (!$tache) {
    echo "Tâche introuvable.";
    exit;
}

// Récupérer tous les projets pour le select
$projets = $pdo->query("SELECT id_projet, titre FROM projets ORDER BY titre ASC")->fetchAll();

// Récupérer tous les employés pour le select responsable
$employes = $pdo->query("SELECT id_employe, nom, prenom FROM employes ORDER BY nom ASC")->fetchAll();

// Traitement du formulaire
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $id_projet = $_POST['id_projet'];
    $responsable = $_POST['responsable'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $progression = $_POST['progression'];
    $statut = $_POST['statut'];

    $update = $pdo->prepare("UPDATE taches SET titre=:titre, description=:description, id_projet=:id_projet,
                             responsable=:responsable, date_debut=:date_debut, date_fin=:date_fin,
                             progression=:progression, statut=:statut WHERE id_tache=:id");
    $update->execute([
        ':titre' => $titre,
        ':description' => $description,
        ':id_projet' => $id_projet,
        ':responsable' => $responsable,
        ':date_debut' => $date_debut,
        ':date_fin' => $date_fin,
        ':progression' => $progression,
        ':statut' => $statut,
        ':id' => $id_tache
    ]);

    header("Location: taches.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container" style="margin-top:100px">
    <h2>Modifier Tâche</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($tache['titre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($tache['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Projet</label>
            <select name="id_projet" class="form-select" required>
                <?php foreach($projets as $p): ?>
                    <option value="<?= $p['id_projet'] ?>" <?= $p['id_projet'] == $tache['id_projet'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Responsable</label>
            <select name="responsable" class="form-select">
                <option value="">-- Aucun --</option>
                <?php foreach($employes as $e): ?>
                    <option value="<?= $e['id_employe'] ?>" <?= $e['id_employe'] == $tache['responsable'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date début</label>
            <input type="date" name="date_debut" class="form-control" value="<?= $tache['date_debut'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control" value="<?= $tache['date_fin'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Progression (%)</label>
            <input type="number" name="progression" class="form-control" value="<?= $tache['progression'] ?>" min="0" max="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
                <?php
                $statuts = ['Non démarrée','En cours','Terminée','En retard'];
                foreach($statuts as $s):
                ?>
                    <option value="<?= $s ?>" <?= $s == $tache['statut'] ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Modifier</button>
        <a href="taches.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
