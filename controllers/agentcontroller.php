<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM utilisateurs WHERE username LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM utilisateurs";
        
    }
    $req=$pdo->query($requete);

    if (isset($_POST['envoie'])) {
        $username=$_POST['username'];
        $mot_de_passe=md5($_POST['mot_de_passe']);
        $role="agent";
        $id_agence=$_POST['id_agence'];
       
        // vérification ID
        $requete="SELECT * FROM utilisateurs WHERE username='$username'";
        // execution de la requête
        $divin=$pdo->query($requete);

        // Vérifier si l'utilisateur existes
        $userexist=$divin->rowcount();
        if ($userexist==0) {
            $requete="INSERT INTO utilisateurs SET username='$username',mot_de_passe='$mot_de_passe',role='$role',id_agence='$id_agence'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Enregistrement effectué avec succès!!!!")
                window.open('agent.php','_self')
            </script>
        <?php

        }else{
             ?>
            <script>
                alert("le code est déjà pris!!!!")
                window.open('ajout-infirmier.php','_self')
            </script>
        <?php
        }

       
    }
//    Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];

    $requete="DELETE FROM utilisateurs WHERE id_utilisateur='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/agent.php','_self')
    </script>
<?php
}
// modification
if (isset($_GET['id2'])) {
    $rech2=$_GET['id2'];
    $requete="SELECT * FROM infirmier WHERE code='$rech2'";
    $req=$pdo->query($requete);
    $infirmierinfo=$req->fetch();

   if($_POST['envoie3']){
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $sexe=$_POST['sexe'];
    $tel=$_POST['tel'];
    $email=$_POST['email'];
    $adresse=$_POST['adresse'];

    $requete="UPDATE infirmier SET nom='$nom',prenom='$prenom',sexe='$sexe', tel='$tel',email='$email',adresse='$adresse' WHERE code='$rech2'";
    $req=$pdo->query($requete);
    
    ?>
        <script>
            alert("Modification effectuée avec succès!!!!")
            window.open('infirmier.php','_self')
        </script>
    <?php
   }

}