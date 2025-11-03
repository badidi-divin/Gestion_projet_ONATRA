<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM dossier WHERE id_dossier='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/policiers.php','_self')
    </script>