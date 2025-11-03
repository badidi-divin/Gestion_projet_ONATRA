<?php
    include '../controllers/agentcontroller.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
   <!-- Menu principale -->
    <?php include 'menu.php'; ?>
    <div class="container-fluid col-xd-12 col-md-6 col-md-offset-3" style="margin-top:80px">
    <div class="card shadow-sm">
        <div class="card-header text-center bg-light">
            <h2>AJOUT</h2>
        </div>
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="code" class="form-label">Username</label>
                    <input type="text" name="username"  required class="form-control">
                </div>
                <div class="mb-3">
                    <label for="nom" class="form-label">Mot de Passe</label>
                    <input type="password" name="mot_de_passe" required class="form-control">
                </div>
                <div class="mb-3">
                    <label for="agence" class="form-label">Agence</label>
                    <select name="id_agence" id="agence" class="form-select">
                        <option value="">-- Sélectionnez une agence --</option>
                        <?php
                        // Connexion PDO
                        $dsn = "mysql:host=localhost;dbname=oval;charset=utf8mb4";
                        $user = "root";
                        $pass = "";

                        try {
                            $pdo = new PDO($dsn, $user, $pass, [
                                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                            ]);

                            // Récupération des agences
                            $stmt = $pdo->query("SELECT id_agence, nom_agence FROM agences ORDER BY nom_agence ASC");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<option value="' . $row['id_agence'] . '">' . htmlspecialchars($row['nom_agence']) . '</option>';
                            }

                        } catch (PDOException $e) {
                            echo '<option value="">Erreur de connexion à la base</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <input type="submit" name="envoie" class="btn btn-success" value="Enregistrer">
                </div>
            </form>
            <p class="text-danger text-center mt-3"><?php if(isset($erreur)){ echo $erreur; } ?></p>
        </div>
    </div>

    </div>
    <script src="../ressources/js/bootstrap.min.css"></script>
</body>
</html>