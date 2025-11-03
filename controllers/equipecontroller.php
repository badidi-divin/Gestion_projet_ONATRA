<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM equipe WHERE agent LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM equipe";
        
    }
    $req=$pdo->query($requete);

    if (isset($_POST['envoie'])) {
        $code=$_POST['agent'];
        $type_equipe=$_POST['type_equipe'];

        // Vérification
        $requete="SELECT * FROM equipe WHERE agent='$code'";
        $req=$pdo->query($requete);
        $verification=$req->rowcount();
        // Fin vérification
        if ($verification==0) {
            $requete="INSERT INTO equipe SET agent='$code',type_equipe='$type_equipe'";
            $req=$pdo->query($requete);
            ?>
                <script>
                    alert("Enregistrement effectué avec succès!!!!")
                    window.open('equipe.php','_self')
                </script>
            <?php
        }else{
            ?>
            <script>
                alert("<?php echo $code; ?> est déjà dans une équipe!!!!")
                window.open('ajout-equipe.php','_self')
            </script>
        <?php
        }
       

        }


//Suppression
if (isset($_GET['id'])) {
  
    $id=$_GET['id'];
    $requete="DELETE FROM equipe WHERE id='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/equipe.php','_self')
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
if (isset($_POST['envoie5'])) {
    $agent=$_POST['agent'];
    $equipe=$_POST['equipe'];

    $requete="INSERT INTO equipe SET agent='$agent',type_equipe='$equipe'";
    $req=$pdo->query($requete)
    ?>
        <script>
            alert("Enregistrement effectuée avec succès!!")
            window.open("../views/equipe.php","_self")
        </script>
    <?php
}