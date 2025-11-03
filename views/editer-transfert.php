<?php
include '../model/connexion.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de transfert manquant.");
}

$id_transfert = intval($_GET['id']);

// Récupération du transfert
$stmt = $pdo->prepare("
    SELECT t.*, col.id_colis, c.nom_client, col.poids, col.volume,
           a1.nom_agence AS agence_depart_name,
           a2.nom_agence AS agence_arrivee_name
    FROM transfert t
    LEFT JOIN colis col ON t.id_colis = col.id_colis
    LEFT JOIN clients c ON col.id_client = c.id_client
    LEFT JOIN agences a1 ON t.agence_depart = a1.id_agence
    LEFT JOIN agences a2 ON t.agence_arrivee = a2.id_agence
    WHERE t.id_transfert = :id_transfert
");
$stmt->execute(['id_transfert' => $id_transfert]);
$transfert = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transfert) {
    die("Transfert non trouvé.");
}

// Traitement du formulaire
if (isset($_POST['envoie'])) {
    $id_colis = !empty($_POST['id_colis']) ? intval($_POST['id_colis']) : null;
    $agence_depart = !empty($_POST['agence_depart']) ? intval($_POST['agence_depart']) : null;
    $agence_arrivee = !empty($_POST['agence_arrivee']) ? intval($_POST['agence_arrivee']) : null;
    $nom_beneficiaire = trim($_POST['nom_beneficiaire']);
    $telephone_beneficiaire = trim($_POST['telephone_beneficiaire']);
    $statut = trim($_POST['statut']);

    if (!$id_colis || !$agence_depart || !$agence_arrivee || empty($nom_beneficiaire) || empty($telephone_beneficiaire) || empty($statut)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $update = $pdo->prepare("
            UPDATE transfert
            SET id_colis = :id_colis,
                agence_depart = :agence_depart,
                agence_arrivee = :agence_arrivee,
                nom_beneficiaire = :nom_beneficiaire,
                telephone_beneficiaire = :telephone_beneficiaire,
                statut = :statut
            WHERE id_transfert = :id_transfert
        ");
        $update->execute([
            'id_colis' => $id_colis,
            'agence_depart' => $agence_depart,
            'agence_arrivee' => $agence_arrivee,
            'nom_beneficiaire' => $nom_beneficiaire,
            'telephone_beneficiaire' => $telephone_beneficiaire,
            'statut' => $statut,
            'id_transfert' => $id_transfert
        ]);

        echo "<script>
                alert('Transfert mis à jour avec succès !');
                window.location.href='transfert.php';
              </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer Transfert</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="container col-md-6 offset-md-3 mt-5">
    <div class="card shadow-sm">
        <div class="card-header text-center bg-light">
            <h2>ÉDITER TRANSFERT</h2>
        </div>
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="id_colis" class="form-label">Colis</label>
                    <select name="id_colis" id="id_colis" class="form-select" required>
                        <?php
                        $stmt_colis = $pdo->query("SELECT col.id_colis, c.nom_client, col.poids, col.volume 
                                                   FROM colis col
                                                   LEFT JOIN clients c ON col.id_client = c.id_client
                                                   ORDER BY col.date_creation DESC");
                        while ($row = $stmt_colis->fetch(PDO::FETCH_ASSOC)) {
                            $selected = $row['id_colis'] == $transfert['id_colis'] ? 'selected' : '';
                            echo '<option value="'.$row['id_colis'].'" '.$selected.'>Colis #'.$row['id_colis'].' - '.$row['nom_client'].' ('.$row['poids'].'kg, '.$row['volume'].'m³)</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="agence_depart" class="form-label">Agence de départ</label>
                    <select name="agence_depart" id="agence_depart" class="form-select" required>
                        <?php
                        $stmt_agence = $pdo->query("SELECT id_agence, nom_agence FROM agences ORDER BY nom_agence ASC");
                        while ($row = $stmt_agence->fetch(PDO::FETCH_ASSOC)) {
                            $selected = $row['id_agence'] == $transfert['agence_depart'] ? 'selected' : '';
                            echo '<option value="'.$row['id_agence'].'" '.$selected.'>'.htmlspecialchars($row['nom_agence']).'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="agence_arrivee" class="form-label">Agence d'arrivée</label>
                    <select name="agence_arrivee" id="agence_arrivee" class="form-select" required>
                        <?php
                        $stmt_agence = $pdo->query("SELECT id_agence, nom_agence FROM agences ORDER BY nom_agence ASC");
                        while ($row = $stmt_agence->fetch(PDO::FETCH_ASSOC)) {
                            $selected = $row['id_agence'] == $transfert['agence_arrivee'] ? 'selected' : '';
                            echo '<option value="'.$row['id_agence'].'" '.$selected.'>'.htmlspecialchars($row['nom_agence']).'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="nom_beneficiaire" class="form-label">Nom Bénéficiaire</label>
                    <input type="text" name="nom_beneficiaire" id="nom_beneficiaire" required class="form-control" value="<?php echo htmlspecialchars($transfert['nom_beneficiaire']); ?>">
                </div>

                <div class="mb-3">
                    <label for="telephone_beneficiaire" class="form-label">Téléphone Bénéficiaire</label>
                    <input type="text" name="telephone_beneficiaire" id="telephone_beneficiaire" required class="form-control" value="<?php echo htmlspecialchars($transfert['telephone_beneficiaire']); ?>">
                </div>

                <div class="mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select name="statut" id="statut" class="form-select" required>
                        <?php
                        $statuts = ['En attente', 'En transit', 'Livré', 'Annulé'];
                        foreach ($statuts as $s) {
                            $selected = $s == $transfert['statut'] ? 'selected' : '';
                            echo '<option value="'.$s.'" '.$selected.'>'.$s.'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <input type="submit" name="envoie" class="btn btn-primary" value="Mettre à jour">
                </div>
            </form>
            <?php if(isset($erreur)) echo '<p class="text-danger text-center mt-3">'.$erreur.'</p>'; ?>
        </div>
    </div>
</div>
</body>
</html>
