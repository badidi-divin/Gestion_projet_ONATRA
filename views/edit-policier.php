<?php
include '../model/connexion.php';

$message = '';

// Vérifier si un ID est passé dans l'URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Récupérer les infos du policier
    $stmt = $pdo->prepare("SELECT * FROM policier WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $policier = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$policier) {
        die("Policier introuvable.");
    }
} else {
    die("ID invalide.");
}

// Traitement du formulaire
if (isset($_POST['update'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $matricule = trim($_POST['matricule']);
    $grade = trim($_POST['grade']);
    $date_recrutement = $_POST['date_recrutement'];

    if (!empty($nom) && !empty($prenom) && !empty($matricule) && !empty($grade)) {
        // Vérifier si le matricule existe déjà pour un autre policier
        $check = $pdo->prepare("SELECT * FROM policier WHERE matricule = :matricule AND id != :id");
        $check->execute([':matricule' => $matricule, ':id' => $id]);

        if ($check->rowCount() > 0) {
            $message = '<div class="alert alert-danger">Erreur : un policier avec ce matricule existe déjà.</div>';
        } else {
            // Mise à jour
            $sql = "UPDATE policier 
                    SET nom = :nom, prenom = :prenom, matricule = :matricule, grade = :grade, date_recrutement = :date_recrutement
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':matricule' => $matricule,
                ':grade' => $grade,
                ':date_recrutement' => $date_recrutement,
                ':id' => $id
            ]);

            $message = '<div class="alert alert-success">Le policier a été modifié avec succès !</div>';

            // Rafraîchir les infos
            $stmt = $pdo->prepare("SELECT * FROM policier WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $policier = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } else {
        $message = '<div class="alert alert-warning">Veuillez remplir tous les champs obligatoires.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Policier</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px; max-width:600px;">
        <h2>Modifier Policier</h2>

        <?= $message; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($policier['nom']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($policier['prenom']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" class="form-control" id="matricule" name="matricule" value="<?= htmlspecialchars($policier['matricule']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Grade</label>
                <select class="form-control" id="grade" name="grade" required>
                    <option value="">-- Sélectionner un grade --</option>
                    <?php
                    $grades = [
                        "Commissaire divisionnaire", "Commissaire", "Sous-commissaire",
                        "Lieutenant", "Sous-lieutenant", "Capitaine",
                        "Adjudant-chef", "Adjudant", "Brigadier-chef", "Brigadier",
                        "Sergent-chef", "Sergent",
                        "Gardien de la paix", "Gardien-chef", "Policier"
                    ];
                    foreach ($grades as $g) {
                        $selected = ($policier['grade'] == $g) ? "selected" : "";
                        echo "<option value='$g' $selected>$g</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="date_recrutement" class="form-label">Date de recrutement</label>
                <input type="date" class="form-control" id="date_recrutement" name="date_recrutement" value="<?= htmlspecialchars($policier['date_recrutement']); ?>">
            </div>

            <button type="submit" name="update" class="btn btn-primary">Mettre à jour</button>
            <a href="policiers.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
