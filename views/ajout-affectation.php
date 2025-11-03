<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../model/connexion.php';

$message = '';

// Récupérer la liste des policiers
$policiers = $pdo->query("SELECT id, nom, prenom FROM policier ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des commissariats
$commissariats = $pdo->query("SELECT id_commissariat, nom FROM commissariat ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['envoie'])) {
    $policier_id = $_POST['policier_id'];
    if ($_SESSION['role']=='admin') {
         $commissariat_id = $_POST['commissariat_id'];
    }else{
        $commissariat_id = $_SESSION['role'];
    }
   
    $date_debut = $_POST['date_debut'];
    $date_fin = !empty($_POST['date_fin']) ? $_POST['date_fin'] : NULL;

    if (!empty($policier_id) && !empty($commissariat_id) && !empty($date_debut)) {
        // Vérifier s'il n'y a pas déjà une affectation identique en cours
  
            // Insertion dans la table affectation
            $sql = "INSERT INTO affectation (policier_id, commissariat_id, date_debut, date_fin)
                    VALUES (:policier_id, :commissariat_id, :date_debut, :date_fin)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':policier_id' => $policier_id,
                ':commissariat_id' => $commissariat_id,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin
            ]);
            $message = "Affectation ajoutée avec succès !";
        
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
    <title>Ajouter une Affectation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>


    <div class="container" style="margin-top:10px; max-width:600px;">
        <h2>Ajouter une Affectation</h2>
        <?php if($message) { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="policier_id" class="form-label">Policier</label>
                <select class="form-control" id="policier_id" name="policier_id" required>
                    <option value="">-- Sélectionner un policier --</option>
                    <?php foreach($policiers as $policier){ ?>
                        <option value="<?php echo $policier['id']; ?>">
                            <?php echo htmlspecialchars($policier['nom'].' '.$policier['prenom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <?php if ($_SESSION['role']=='admin') { ?>
                
            
            <div class="mb-3">
                <label for="commissariat_id" class="form-label">Commissariat</label>
                <select class="form-control" id="commissariat_id" name="commissariat_id" required>
                    <option value="">-- Sélectionner un commissariat --</option>
                    <?php foreach($commissariats as $commissariat){ ?>
                        <option value="<?php echo $commissariat['id_commissariat']; ?>">
                            <?php echo htmlspecialchars($commissariat['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <?php } ?>

            <div class="mb-3">
                <label for="date_debut" class="form-label">Date de début</label>
                <input type="date" class="form-control" id="date_debut" name="date_debut" required>
            </div>

            <div class="mb-3">
                <label for="date_fin" class="form-label">Date de fin (optionnelle)</label>
                <input type="date" class="form-control" id="date_fin" name="date_fin">
            </div>

            <button type="submit" name="envoie" class="btn btn-success">Ajouter</button>
            <a href="affectation.php" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
</body>
</html>
