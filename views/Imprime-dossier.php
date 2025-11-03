<?php
include '../model/connexion.php';

// Initialisation des variables de recherche
$id_dossier = $_GET['id_dossier'] ?? '';
$id_commissariat = $_GET['id_commissariat'] ?? '';
$etat = $_GET['etat'] ?? '';
$date_debut = $_GET['date_debut'] ?? '';
$date_fin = $_GET['date_fin'] ?? '';

// Construire la requête avec filtres dynamiques
$conditions = [];
$params = [];

if(!empty($id_dossier)){
    $conditions[] = "d.id_dossier = :id_dossier";
    $params[':id_dossier'] = $id_dossier;
}

if(!empty($id_commissariat)){
    $conditions[] = "d.id_commissariat = :id_commissariat";
    $params[':id_commissariat'] = $id_commissariat;
}

if(!empty($etat)){
    $conditions[] = "d.etat = :etat";
    $params[':etat'] = $etat;
}

if(!empty($date_debut) && !empty($date_fin)){
    $conditions[] = "d.date_ouverture BETWEEN :date_debut AND :date_fin";
    $params[':date_debut'] = $date_debut;
    $params[':date_fin'] = $date_fin;
}

// Construction finale de la requête
$sql = "SELECT d.*, c.nom AS commissariat_nom 
        FROM dossier d 
        LEFT JOIN commissariat c ON d.id_commissariat = c.id_commissariat";

if(count($conditions) > 0){
    $sql .= " WHERE ".implode(" AND ", $conditions);
}

$sql .= " ORDER BY d.date_ouverture DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Récupérer tous les commissariats pour le filtre
$commissariats = $pdo->query("SELECT * FROM commissariat ORDER BY nom ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Impression des Dossiers</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script>
function imprimer(){
    window.print();
}
</script>
</head>
<body>
<div class="container" style="margin-top:50px">
    <h2>Liste des Dossiers</h2>

    <!-- Formulaire de recherche multi-critère -->
    <form method="get" class="mb-3">
        <div class="row g-2">
            <div class="col-md-2">
                <input type="number" class="form-control" name="id_dossier" placeholder="Numéro dossier" value="<?php echo htmlspecialchars($id_dossier); ?>">
            </div>
            <div class="col-md-3">
                <select name="id_commissariat" class="form-control">
                    <option value="">-- Commissariat --</option>
                    <?php foreach($commissariats as $c){
                        $selected = ($id_commissariat == $c['id_commissariat']) ? 'selected' : '';
                        echo "<option value='{$c['id_commissariat']}' $selected>{$c['nom']}</option>";
                    } ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="etat" class="form-control">
                    <option value="">-- Etat --</option>
                    <?php 
                    $etats = ['En cours','Traité','Clos','Suspendu'];
                    foreach($etats as $e){
                        $selected = ($etat == $e) ? 'selected' : '';
                        echo "<option value='$e' $selected>$e</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="date_debut" placeholder="Du" value="<?php echo htmlspecialchars($date_debut); ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="date_fin" placeholder="Au" value="<?php echo htmlspecialchars($date_fin); ?>">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </div>
    </form>

    <button class="btn btn-success mb-3" onclick="imprimer()">Imprimer</button>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead style="background-color:black;color:white">
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Etat</th>
                    <th>Date ouverture</th>
                    <th>Date clôture</th>
                    <th>Commissariat</th>
                </tr>
            </thead>
            <tbody>
                <?php while($dossier = $stmt->fetch()){ ?>
                    <tr>
                        <td><?php echo $dossier['id_dossier']; ?></td>
                        <td><?php echo htmlspecialchars($dossier['titre']); ?></td>
                        <td><?php echo htmlspecialchars($dossier['description']); ?></td>
                        <td><?php echo $dossier['etat']; ?></td>
                        <td><?php echo $dossier['date_ouverture']; ?></td>
                        <td><?php echo $dossier['date_cloture'] ?? '-'; ?></td>
                        <td><?php echo $dossier['commissariat_nom'] ?? '-'; ?></td>
                    </tr>
                <?php } ?>
                <?php if($stmt->rowCount() == 0){ ?>
                    <tr>
                        <td colspan="7" class="text-center">Aucun dossier trouvé</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
