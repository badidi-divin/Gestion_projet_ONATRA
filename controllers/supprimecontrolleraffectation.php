<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM affectation WHERE id='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/affectation.php','_self')
    </script>