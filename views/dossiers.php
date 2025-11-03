<?php
include '../model/connexion.php';

$conditions = [];
$params = [];

if (isset($_GET['envoierech'])) {
    // Multi-critères
    if (!empty($_GET['id_dossier'])) {
        $conditions[] = "d.id_dossier = :id_dossier";
        $params[':id_dossier'] = $_GET['id_dossier'];
    }

    if (!empty($_GET['commissariat_id'])) {
        $conditions[] = "d.id_commissariat = :commissariat_id";
        $params[':commissariat_id'] = $_GET['commissariat_id'];
    }

    if (!empty($_GET['date_ouverture_debut'])) {
        $conditions[] = "d.date_ouverture >= :date_ouverture_debut";
        $params[':date_ouverture_debut'] = $_GET['date_ouverture_debut'];
    }

    if (!empty($_GET['date_ouverture_fin'])) {
        $conditions[] = "d.date_ouverture <= :date_ouverture_fin";
        $params[':date_ouverture_fin'] = $_GET['date_ouverture_fin'];
    }

    if (!empty($_GET['date_cloture_debut'])) {
        $conditions[] = "d.date_cloture >= :date_cloture_debut";
        $params[':date_cloture_debut'] = $_GET['date_cloture_debut'];
    }

    if (!empty($_GET['date_cloture_fin'])) {
        $conditions[] = "d.date_cloture <= :date_cloture_fin";
        $params[':date_cloture_fin'] = $_GET['date_cloture_fin'];
    }

    $sql = "SELECT d.*, c.nom AS commissariat_nom 
            FROM dossier d 
            LEFT JOIN commissariat c ON d.id_commissariat = c.id_commissariat";

    if ($conditions) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY d.date_ouverture DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->query("SELECT d.*, c.nom AS commissariat_nom 
                         FROM dossier d 
                         LEFT JOIN commissariat c ON d.id_commissariat = c.id_commissariat 
                         ORDER BY d.date_ouverture DESC");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Dossiers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container-fluid" style="margin-top:100px">
    <h2>Liste des Dossiers</h2>

    <form action="" method="get">
        <div class="row">
            <div class="col-md-2 mb-2">
                <label class="form-label">Numéro dossier</label>
                <input type="number" class="form-control" name="id_dossier" value="<?php echo $_GET['id_dossier'] ?? ''; ?>">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label">Commissariat</label>
                <select class="form-control" name="commissariat_id">
                    <option value="">-- Tous --</option>
                    <?php
                    $commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC");
                    while ($comm = $commissariats->fetch()) {
                        $selected = (isset($_GET['commissariat_id']) && $_GET['commissariat_id'] == $comm['id_commissariat']) ? 'selected' : '';
                        echo "<option value='{$comm['id_commissariat']}' $selected>".htmlspecialchars($comm['nom'])."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Date ouverture début</label>
                <input type="date" class="form-control" name="date_ouverture_debut" value="<?php echo $_GET['date_ouverture_debut'] ?? ''; ?>">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Date ouverture fin</label>
                <input type="date" class="form-control" name="date_ouverture_fin" value="<?php echo $_GET['date_ouverture_fin'] ?? ''; ?>">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Date clôture début</label>
                <input type="date" class="form-control" name="date_cloture_debut" value="<?php echo $_GET['date_cloture_debut'] ?? ''; ?>">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Date clôture fin</label>
                <input type="date" class="form-control" name="date_cloture_fin" value="<?php echo $_GET['date_cloture_fin'] ?? ''; ?>">
            </div>
        </div>
        <div class="mt-2">
            <button type="submit" class="btn btn-danger" name="envoierech">Rechercher</button>
            <a href="ajout-dossier.php" class="btn btn-success">Ajouter</a>
            <a href="Imprime-dossier.php" class="btn btn-success">Imprimer</a>
        </div>
    </form>

    <div class="table-responsive mt-3">
        <table class="table table-striped">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>État</th>
                    <th>Date ouverture</th>
                    <th>Date clôture</th>
                    <th>Commissariat</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($dossier = $stmt->fetch()){ ?>
                    <tr>
                        <td><?php echo $dossier['id_dossier']; ?></td>
                        <td><?php echo htmlspecialchars($dossier['titre']); ?></td>
                        <td><?php echo htmlspecialchars($dossier['description']); ?></td>
                        <td><?php echo htmlspecialchars($dossier['etat']); ?></td>
                        <td><?php echo htmlspecialchars($dossier['date_ouverture']); ?></td>
                        <td><?php echo htmlspecialchars($dossier['date_cloture'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($dossier['commissariat_nom'] ?? '-'); ?></td>
                        <td>
                            <a href="edit-dossier.php?id=<?php echo $dossier['id_dossier']; ?>" class="btn btn-primary">Editer</a>
                            <?php
                                if ($_SESSION['role']=='admin') { ?>
                            <a onclick="return confirm('Etes-vous sûr?')" href="../controllers/supprimecontrollerdossier.php?id=<?php echo $dossier['id_dossier']; ?>" class="btn btn-danger">Supprimer</a>
                            <?php    } ?>
                            
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
