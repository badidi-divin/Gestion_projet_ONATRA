<?php
    include '../model/connexion.php';
    $id=$_GET['id'];

    $requete="DELETE FROM commissariat WHERE id_commissariat='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/commissariat.php','_self')
    </script>