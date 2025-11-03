<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM transfert WHERE id_transfert='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/transfert.php','_self')
    </script>