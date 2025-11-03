<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM medecin WHERE code LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM medecin";
        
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
        $specialite=$_POST['specialite'];

         // vérification ID
         $requete="SELECT * FROM medecin WHERE code='$code'";
         // execution de la requête
         $divin=$pdo->query($requete);
 
         // Vérifier si l'utilisateur existes
         $userexist=$divin->rowcount();
         if ($userexist==0) {

        $requete="INSERT INTO medecin SET code='$code',nom='$nom',prenom='$prenom',sexe='$sexe', tel='$tel',email='$email',adresse='$adresse',specialite='$specialite'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Enregistrement effectué avec succès!!!!")
                window.open('medecin.php','_self')
            </script>
        <?php
         }else{
            ?>
            <script>
                alert("le code est déjà pris!!!!")
                window.open('ajout-medecin.php','_self')
            </script>
        <?php
         }
    }
//    Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];

    $requete="DELETE FROM medecin WHERE code='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/medecin.php','_self')
    </script>
<?php
}
// modification
if (isset($_GET['id2'])) {
    $rech2=$_GET['id2'];
    $requete="SELECT * FROM medecin WHERE code='$rech2'";
    $req=$pdo->query($requete);
    $infirmierinfo=$req->fetch();

   if(isset($_POST['envoie3'])){

    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $sexe=$_POST['sexe'];
    $tel=$_POST['tel'];
    $email=$_POST['email'];
    $adresse=$_POST['adresse'];
    $specialite=$_POST['specialite'];

    $requete="UPDATE medecin SET nom='$nom',prenom='$prenom',sexe='$sexe', tel='$tel',email='$email',adresse='$adresse',specialite='$specialite' WHERE code='$rech2'";
    $req=$pdo->query($requete);
    
    ?>
        <script>
            alert("Modification effectuée avec succès!!!!")
            window.open('medecin.php','_self')
        </script>
    <?php
   }

}