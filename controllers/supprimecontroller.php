<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM division_commune WHERE id='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/div-com.php','_self')
    </script>