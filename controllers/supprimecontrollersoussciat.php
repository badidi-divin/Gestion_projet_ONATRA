<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM sous_sciat WHERE id='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/sous-sciat.php','_self')
    </script>