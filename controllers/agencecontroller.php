<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM agences WHERE nom_agence LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM agences";
        
    }
    $req=$pdo->query($requete);

    if (isset($_POST['envoie'])) {
        $nom_agence=$_POST['nom_agence'];
        $type_agence=$_POST['type_agence'];
        $site=$_POST['site'];
     

        // vérification ID
        $requete="SELECT * FROM agences WHERE nom_agence='$nom_agence'";
        // execution de la requête
        $divin=$pdo->query($requete);

        // Vérifier si l'utilisateur existes
        $userexist=$divin->rowcount();
        if ($userexist==0) {
            $requete="INSERT INTO agences SET nom_agence='$nom_agence',type_agence='$type_agence',site='$site'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Enregistrement effectué avec succès!!!!")
                window.open('agence.php','_self')
            </script>
        <?php

        }else{
             ?>
            <script>
                alert("le nom de site est déjà ecrit!!!")
                window.open('agence.php','_self')
            </script>
        <?php
        }

       
    }
//    Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];

    $requete="DELETE FROM agences WHERE id_agence='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/agence.php','_self')
    </script>
<?php
}
// modification
if (isset($_GET['id2'])) {
    $rech2=$_GET['id2'];
    $requete="SELECT * FROM agences WHERE id_agence='$rech2'";
    $req=$pdo->query($requete);
    $infirmierinfo=$req->fetch();

   if($_POST['envoie3']){
    $nom_agence=$_POST['nom_agence'];
    $type_agence=$_POST['type_agence'];
    $site=$_POST['site'];

    $requete="UPDATE agences SET nom_agence='$nom_agence',type_agence='$type_agence',site='$site' WHERE id_agence='$rech2'";
    $req=$pdo->query($requete);
    
    ?>
        <script>
            alert("Modification effectuée avec succès!!!!")
            window.open('agence.php','_self')
        </script>
    <?php
   }

}