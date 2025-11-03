<?php
    include '../model/connexion.php';
    $requete="SELECT * FROM agences ORDER BY nom_agence ASC";
    $req=$pdo->query($requete);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion statistique</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
   <!-- Menu principale -->
    <div class="container-fluid">
    
        <div class="form-group">
            <div id="toolbar" align="center">
               <h2>LISTE DES AGENCES</h2> 
            </div>
        </div>
        <div class="table-responsive mt-3">
        <table class="table table-striped">
                <thead style="background-color:black;color:white">
                    <th>ID</th><th>NOM_AGENCE</th><th>TYPE_AGENCE</th><th>DATES</th>
                </thead>
                <tbody>
                    <?php while( $infirmierinfo=$req->fetch()){
                        ?>
                    <tr>
                        <td><?php echo $infirmierinfo['id_agence']; ?></td>
                        <td><?php echo $infirmierinfo['nom_agence']; ?></td>
                        <td><?php echo $infirmierinfo['type_agence']; ?></td>
                        <td><?php echo $infirmierinfo['dates']; ?></td>
                       
                        
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
