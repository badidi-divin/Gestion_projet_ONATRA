<?php
include '../model/connexion.php';
include 'menu.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: employes.php");
    exit;
}

$id = intval($_GET['id']);
$msg = "";

// Récupération des données existantes
$stmt = $pdo->prepare("SELECT * FROM employes WHERE id_employe = :id");
$stmt->execute([':id' => $id]);
$employe = $stmt->fetch();

if (!$employe) {
    echo "<div class='alert alert-danger text-center mt-5'>Employé introuvable !</div>";
    exit;
}

// Traitement du formulaire
if (isset($_POST['update_employe'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $poste = htmlspecialchars($_POST['poste']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $date_embauche = $_POST['date_embauche'];
    $statut = $_POST['statut'];

    // Vérification si l'email existe déjà pour un autre employé
    $stmtCheck = $pdo->prepare("SELECT * FROM employes WHERE email = :email AND id_employe != :id");
    $stmtCheck->execute([':email' => $email, ':id' => $id]);

    if ($stmtCheck->rowCount() > 0) {
        $msg = "Un autre employé utilise déjà cet email !";
    } else {
        $stmtUpdate = $pdo->prepare("UPDATE employes SET
            nom = :nom,
            prenom = :prenom,
            poste = :poste,
            email = :email,
            telephone = :telephone,
            date_embauche = :date_embauche,
            statut = :statut
            WHERE id_employe = :id
        ");
        $stmtUpdate->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':poste' => $poste,
            ':email' => $email,
            ':telephone' => $telephone,
            ':date_embauche' => $date_embauche,
            ':statut' => $statut,
            ':id' => $id
        ]);
        $msg = "Employé mis à jour avec succès !";

        // Recharger les données mises à jour
        $stmt = $pdo->prepare("SELECT * FROM employes WHERE id_employe = :id");
        $stmt->execute([':id' => $id]);
        $employe = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Employé</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 80px; background-color: #f8f9fa; }
        .card { border-radius: 15px; }
        .btn-custom:hover { transform: scale(1.05); transition: 0.3s; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
        <h3 class="text-center mb-4">Modifier Employé</h3>

        <?php if($msg != ""): ?>
            <div class="alert alert-info"><?= $msg; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" required value="<?= htmlspecialchars($employe['nom']); ?>">
            </div>

            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" required value="<?= htmlspecialchars($employe['prenom']); ?>">
            </div>

            <div class="mb-3">
                <label for="poste" class="form-label">Poste</label>
                <input type="text" name="poste" id="poste" class="form-control" value="<?= htmlspecialchars($employe['poste']); ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($employe['email']); ?>">
            </div>

            <div class="mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-control" value="<?= htmlspecialchars($employe['telephone']); ?>">
            </div>

            <div class="mb-3">
                <label for="date_embauche" class="form-label">Date d'embauche</label>
                <input type="date" name="date_embauche" id="date_embauche" class="form-control" value="<?= $employe['date_embauche']; ?>">
            </div>

            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select name="statut" id="statut" class="form-select">
                    <option value="Actif" <?= $employe['statut'] == 'Actif' ? 'selected' : ''; ?>>Actif</option>
                    <option value="Inactif" <?= $employe['statut'] == 'Inactif' ? 'selected' : ''; ?>>Inactif</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" name="update_employe" class="btn btn-primary btn-custom">Mettre à jour</button>
                <a href="employes.php" class="btn btn-secondary btn-custom">Retour</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
