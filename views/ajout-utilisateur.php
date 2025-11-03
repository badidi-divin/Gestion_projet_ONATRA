<?php
include '../model/connexion.php';

$message = '';

// Récupération des commissariats pour le select role
$commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC")->fetchAll();

if (isset($_POST['envoie'])) {
    $nom_utilisateur = trim($_POST['nom_utilisateur']);
    $mot_de_passe = trim($_POST['mot_de_passe']);
    $role = $_POST['role'];

    if (!empty($nom_utilisateur) && !empty($mot_de_passe) && !empty($role)) {
        // Vérifier si le nom_utilisateur existe déjà
        $check = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = :nom_utilisateur");
        $check->execute([':nom_utilisateur' => $nom_utilisateur]);

        if ($check->rowCount() > 0) {
            $message = "Erreur : un utilisateur avec ce nom existe déjà.";
        } else {
            // Hash du mot de passe
            $hashed_password = md5($mot_de_passe);

            // Insertion dans la table utilisateurs
            $sql = "INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe, role) 
                    VALUES (:nom_utilisateur, :mot_de_passe, :role)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom_utilisateur' => $nom_utilisateur,
                ':mot_de_passe' => $hashed_password,
                ':role' => $role
            ]);

            $message = "L'utilisateur a été ajouté avec succès !";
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
    <title>Ajouter un Utilisateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container" style="margin-top:100px; max-width:600px;">
        <h2>Ajouter un Utilisateur</h2>
        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom_utilisateur" class="form-label">Nom utilisateur</label>
                <input type="text" class="form-control" id="nom_utilisateur" name="nom_utilisateur" required>
            </div>
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Rôle (Commissariat)</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="admin">-- Administrateur --</option>
                    <?php foreach($commissariats as $com) { ?>
                        <option value="<?php echo htmlspecialchars($com['nom']); ?>">
                            <?php echo htmlspecialchars($com['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
            <a href="utilisateurs.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
