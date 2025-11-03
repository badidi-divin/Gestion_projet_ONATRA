<?php
include '../model/connexion.php';


$conditions = [];
$params = [];

if (isset($_GET['envoierech'])) {
    // Filtrage par policier
    if (!empty($_GET['policier'])) {
        $conditions[] = "(p.nom LIKE :policier OR p.prenom LIKE :policier)";
        $params[':policier'] = "%".$_GET['policier']."%";
    }

    // Filtrage par commissariat
    if (!empty($_GET['commissariat_id'])) {
        $conditions[] = "a.commissariat_id = :commissariat_id";
        $params[':commissariat_id'] = $_GET['commissariat_id'];
    }

    // Filtrage par date de début
    if (!empty($_GET['date_debut_debut'])) {
        $conditions[] = "a.date_debut >= :date_debut_debut";
        $params[':date_debut_debut'] = $_GET['date_debut_debut'];
    }
    if (!empty($_GET['date_debut_fin'])) {
        $conditions[] = "a.date_debut <= :date_debut_fin";
        $params[':date_debut_fin'] = $_GET['date_debut_fin'];
    }

    // Filtrage par date de fin
    if (!empty($_GET['date_fin_debut'])) {
        $conditions[] = "a.date_fin >= :date_fin_debut";
        $params[':date_fin_debut'] = $_GET['date_fin_debut'];
    }
    if (!empty($_GET['date_fin_fin'])) {
        $conditions[] = "a.date_fin <= :date_fin_fin";
        $params[':date_fin_fin'] = $_GET['date_fin_fin'];
    }

    $sql = "SELECT a.*, p.nom AS policier_nom, p.prenom AS policier_prenom, c.nom AS commissariat_nom
            FROM affectation a
            LEFT JOIN policier p ON a.policier_id = p.id
            LEFT JOIN commissariat c ON a.commissariat_id = c.id_commissariat";

    if ($conditions) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY a.date_debut DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

} else {
    $stmt = $pdo->query("SELECT a.*, p.nom AS policier_nom, p.prenom AS policier_prenom, c.nom AS commissariat_nom
                         FROM affectation a
                         LEFT JOIN policier p ON a.policier_id = p.id
                         LEFT JOIN commissariat c ON a.commissariat_id = c.id_commissariat
                         ORDER BY a.date_debut DESC");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des Affectations</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container-fluid" style="margin-top:100px">
    <h2>Liste des Affectations</h2>

  <form action="" method="get" class="mb-3">
    <div class="row g-2">
        <div class="col-md-3">
            <label>Policier</label>
            <input type="text" class="form-control" name="policier" placeholder="Nom ou prénom" value="<?php echo $_GET['policier'] ?? ''; ?>">
        </div>
        <div class="col-md-3">
            <label>Commissariat</label>
            <select class="form-control" name="commissariat_id">
                <option value="">-- Tous les commissariats --</option>
                <?php
                $commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC");
                while ($c = $commissariats->fetch()) {
                    $selected = (isset($_GET['commissariat_id']) && $_GET['commissariat_id']==$c['id_commissariat']) ? 'selected' : '';
                    echo "<option value='{$c['id_commissariat']}' $selected>".htmlspecialchars($c['nom'])."</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <label>Date début (Du)</label>
            <input type="date" class="form-control" name="date_debut_debut" value="<?php echo $_GET['date_debut_debut'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <label>Date début (Au)</label>
            <input type="date" class="form-control" name="date_debut_fin" value="<?php echo $_GET['date_debut_fin'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <label>Date fin (Du)</label>
            <input type="date" class="form-control" name="date_fin_debut" value="<?php echo $_GET['date_fin_debut'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <label>Date fin (Au)</label>
            <input type="date" class="form-control" name="date_fin_fin" value="<?php echo $_GET['date_fin_fin'] ?? ''; ?>">
        </div>
    </div>
    <div class="mt-2">
        <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
        <a href="ajout-affectation.php" class="btn btn-success">Ajouter</a>
        <a href="Imprime-affectation.php" class="btn btn-success">Imprimer</a>
    </div>
</form>


    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Policier</th>
                    <th>Commissariat</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($affectation = $stmt->fetch()){ ?>
                    <tr>
                        <td><?php echo $affectation['id']; ?></td>
                        <td><?php echo htmlspecialchars($affectation['policier_nom'].' '.$affectation['policier_prenom']); ?></td>
                        <td><?php echo htmlspecialchars($affectation['commissariat_nom'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($affectation['date_debut']); ?></td>
                        <td><?php echo htmlspecialchars($affectation['date_fin'] ?? '-'); ?></td>
                        <td>
                            <a href="edit-affectation.php?id=<?php echo $affectation['id']; ?>" class="btn btn-primary">Editer</a>
                            <?php
                                if ($_SESSION['role']=='admin') { ?>
                                  
                            <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrolleraffectation.php?id=<?php echo $affectation['id']; ?>" class="btn btn-danger">Supprimer</a>
                             
                             <?php   } ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php if($stmt->rowCount() == 0){ ?>
                    <tr>
                        <td colspan="6" class="text-center">Aucune affectation trouvée</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
