<?php
include '../model/connexion.php';

$message = '';

if (isset($_POST['envoie'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $matricule = trim($_POST['matricule']);
    $grade = trim($_POST['grade']);
    $date_recrutement = $_POST['date_recrutement'];

    if (!empty($nom) && !empty($prenom) && !empty($matricule) && !empty($grade)) {
        // Vérifier si le matricule existe déjà
        $check = $pdo->prepare("SELECT * FROM policier WHERE matricule = :matricule");
        $check->execute([':matricule' => $matricule]);
        if ($check->rowCount() > 0) {
            $message = "Erreur : un policier avec ce matricule existe déjà.";
        } else {
            // Insertion dans la table policier
            $sql = "INSERT INTO policier (nom, prenom, matricule, grade, date_recrutement) 
                    VALUES (:nom, :prenom, :matricule, :grade, :date_recrutement)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':matricule' => $matricule,
                ':grade' => $grade,
                ':date_recrutement' => $date_recrutement
            ]);
            $message = "Le policier a été ajouté avec succès !";
        }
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
    <title>Ajouter un Policier</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px; max-width:600px;">
        <h2>Ajouter un Policier</h2>
        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
            </div>
            <div class="mb-3">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" class="form-control" id="matricule" name="matricule" required>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Grade</label>
                <select class="form-control" id="grade" name="grade" required>
                    <option value="">-- Sélectionner un grade --</option>
                    
                    <!-- Officiers supérieurs -->
                    <option value="Commissaire divisionnaire">Commissaire divisionnaire</option>
                    <option value="Commissaire">Commissaire</option>
                    <option value="Sous-commissaire">Sous-commissaire</option>

                    <!-- Officiers subalternes -->
                    <option value="Lieutenant">Lieutenant</option>
                    <option value="Sous-lieutenant">Sous-lieutenant</option>
                    <option value="Capitaine">Capitaine</option>

                    <!-- Sous-officiers -->
                    <option value="Adjudant-chef">Adjudant-chef</option>
                    <option value="Adjudant">Adjudant</option>
                    <option value="Brigadier-chef">Brigadier-chef</option>
                    <option value="Brigadier">Brigadier</option>
                    <option value="Sergent-chef">Sergent-chef</option>
                    <option value="Sergent">Sergent</option>

                    <!-- Policiers de base -->
                    <option value="Gardien de la paix">Gardien de la paix</option>
                    <option value="Gardien-chef">Gardien-chef</option>
                    <option value="Policier">Policier</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="date_recrutement" class="form-label">Date de recrutement</label>
                <input type="date" class="form-control" id="date_recrutement" name="date_recrutement">
            </div>
            <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
            <a href="policiers.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
