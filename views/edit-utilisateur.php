<?php
include '../model/connexion.php';

// Vérifier que l'ID est passé en GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: utilisateurs.php");
    exit;
}

$id = intval($_GET['id']);

// Récupérer les informations de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
$stmt->execute([':id' => $id]);
$utilisateur = $stmt->fetch();

if (!$utilisateur) {
    echo "<p class='text-danger text-center mt-5'>Utilisateur introuvable.</p>";
    exit;
}

// Traitement du formulaire
if (isset($_POST['update_user'])) {
    $prenom = htmlspecialchars($_POST['prenom']);
    $nom = htmlspecialchars($_POST['nom']);
    $nom_utilisateur = htmlspecialchars($_POST['nom_utilisateur']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $poste = htmlspecialchars($_POST['poste']);
    $date_embauche = $_POST['date_embauche'];
    $role = $_POST['role'];
    $actif = isset($_POST['actif']) ? 1 : 0;

    // Mise à jour du mot de passe seulement si rempli
    if (!empty($_POST['mot_de_passe'])) {
        $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
        $sql = "UPDATE utilisateurs SET prenom=:prenom, nom=:nom, nom_utilisateur=:nom_utilisateur, email=:email,
                telephone=:telephone, poste=:poste, date_embauche=:date_embauche, mot_de_passe=:mot_de_passe, role=:role, actif=:actif
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':prenom'=>$prenom, ':nom'=>$nom, ':nom_utilisateur'=>$nom_utilisateur, ':email'=>$email,
            ':telephone'=>$telephone, ':poste'=>$poste, ':date_embauche'=>$date_embauche,
            ':mot_de_passe'=>$mot_de_passe, ':role'=>$role, ':actif'=>$actif, ':id'=>$id
        ]);
    } else {
        $sql = "UPDATE utilisateurs SET prenom=:prenom, nom=:nom, nom_utilisateur=:nom_utilisateur, email=:email,
                telephone=:telephone, poste=:poste, date_embauche=:date_embauche, role=:role, actif=:actif
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':prenom'=>$prenom, ':nom'=>$nom, ':nom_utilisateur'=>$nom_utilisateur, ':email'=>$email,
            ':telephone'=>$telephone, ':poste'=>$poste, ':date_embauche'=>$date_embauche,
            ':role'=>$role, ':actif'=>$actif, ':id'=>$id
        ]);
    }

    $msg = "Utilisateur mis à jour avec succès!";
    // Recharger les données
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $utilisateur = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Utilisateur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { padding-top: 70px; }
.card { max-width: 700px; margin: auto; }
</style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Modifier l'utilisateur</h3>
        <?php if(isset($msg)) : ?>
            <div class="alert alert-success"><?= $msg; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($utilisateur['prenom']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($utilisateur['nom']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nom d'utilisateur</label>
                <input type="text" name="nom_utilisateur" class="form-control" required value="<?= htmlspecialchars($utilisateur['nom_utilisateur']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($utilisateur['email']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($utilisateur['telephone']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Poste</label>
                <input type="text" name="poste" class="form-control" value="<?= htmlspecialchars($utilisateur['poste']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Date d'embauche</label>
                <input type="date" name="date_embauche" class="form-control" value="<?= $utilisateur['date_embauche'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" name="mot_de_passe" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-select" required>
                    <?php
                    $roles = ['admin', 'chef_projet', 'responsable', 'utilisateur'];
                    foreach($roles as $r){
                        $sel = ($utilisateur['role'] == $r) ? 'selected' : '';
                        echo "<option value='$r' $sel>$r</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="actif" id="actif" <?= $utilisateur['actif'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="actif">Actif</label>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" name="update_user" class="btn btn-success">Enregistrer</button>
                <a href="utilisateurs.php" class="btn btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
