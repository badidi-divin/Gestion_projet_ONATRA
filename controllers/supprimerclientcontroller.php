<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM clients WHERE id_client='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/client.php','_self')
    </script>