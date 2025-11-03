<?php
include '../model/connexion.php';

$message = '';

if (isset($_POST['envoie'])) {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $etat = $_POST['etat'];
    $date_ouverture = $_POST['date_ouverture'];
    $date_cloture = $_POST['date_cloture'] ?: null;
    if ($_SESSION['role']=='admin') {
         $id_commissariat = $_POST['id_commissariat'] ?: null;
    }else{
         $id_commissariat=$_SESSION['role'];
    }
   
    if (!empty($titre) && !empty($etat) && !empty($date_ouverture)) {
        $sql = "INSERT INTO dossier (titre, description, etat, date_ouverture, date_cloture, id_commissariat) 
                VALUES (:titre, :description, :etat, :date_ouverture, :date_cloture, :id_commissariat)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':description' => $description,
            ':etat' => $etat,
            ':date_ouverture' => $date_ouverture,
            ':date_cloture' => $date_cloture,
            ':id_commissariat' => $id_commissariat
        ]);
        $message = "Le dossier a été ajouté avec succès !";
    } else {
        $message = "Veuillez remplir tous les champs obligatoires.";
    }
}

// Récupérer la liste des commissariats
$commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Dossier</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>


    <div class="container" style="margin-top:10px; max-width:700px;">
        <h2>Ajouter un Dossier</h2>
        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label for="etat" class="form-label">État</label>
                <select class="form-control" id="etat" name="etat" required>
                    <option value="">-- Sélectionner l'état --</option>
                    <option value="En cours">En cours</option>
                    <option value="Traité">Traité</option>
                    <option value="Clos">Clos</option>
                    <option value="Suspendu">Suspendu</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="date_ouverture" class="form-label">Date d'ouverture</label>
                <input type="date" class="form-control" id="date_ouverture" name="date_ouverture" required>
            </div>

            <div class="mb-3">
                <label for="date_cloture" class="form-label">Date de clôture</label>
                <input type="date" class="form-control" id="date_cloture" name="date_cloture">
            </div>
            <?php
                session_start();
                if ($_SESSION['role']=='admin') { ?>
                    <div class="mb-3">
                <label for="id_commissariat" class="form-label">Commissariat</label>
                <select class="form-control" id="id_commissariat" name="id_commissariat">
                    <option value="">-- Sélectionner un commissariat --</option>
                    <?php while($c = $commissariats->fetch()){ ?>
                        <option value="<?php echo $c['id_commissariat']; ?>"><?php echo htmlspecialchars($c['nom']); ?></option>
                    <?php } ?>
                </select>
            </div>
                <?php } ?>
           

            <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
            <a href="dossiers.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
