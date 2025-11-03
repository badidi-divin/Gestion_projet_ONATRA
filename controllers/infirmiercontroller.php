<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM infirmier WHERE code LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM infirmier";
        
    }
    $req=$pdo->query($requete);

    if (isset($_POST['envoie'])) {
        $code=$_POST['code'];
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $sexe=$_POST['sexe'];
        $tel=$_POST['tel'];
        $email=$_POST['email'];
        $adresse=$_POST['adresse'];


        // vérification ID
        $requete="SELECT * FROM infirmier WHERE code='$code'";
        // execution de la requête
        $divin=$pdo->query($requete);

        // Vérifier si l'utilisateur existes
        $userexist=$divin->rowcount();
        if ($userexist==0) {
            $requete="INSERT INTO infirmier SET code='$code',nom='$nom',prenom='$prenom',sexe='$sexe', tel='$tel',email='$email',adresse='$adresse'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Enregistrement effectué avec succès!!!!")
                window.open('infirmier.php','_self')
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

    $requete="DELETE FROM infirmier WHERE code='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/infirmier.php','_self')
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