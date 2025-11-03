<?php
    include '../model/connexion.php';

    // Selection des infirmiers
    if (isset($_GET['envoierech'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM patient WHERE id_patient LIKE '%$rech%'";
        
    }else{
        $requete="SELECT * FROM patient";
        
    }
    $req=$pdo->query($requete);

    if (isset($_POST['envoie'])) {
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $sexe=$_POST['sexe'];
        $date_naissance=$_POST['date_naissance'];
        $adresse=$_POST['adresse'];
        $telephone=$_POST['telephone'];
        $email=$_POST['email'];
        $groupe_sanguin=$_POST['groupe_sanguin'];
        $etat_civil=$_POST['etat_civil'];
        $numero_dossier=$_POST['numero_dossier'];
        $age=$_POST['age'];
        

         // vérification ID
         $requete="SELECT * FROM patient WHERE numero_dossier='$numero_dossier'"; 
         // execution de la requête
         $divin=$pdo->query($requete);
 
         // Vérifier si l'utilisateur existes
         $userexist=$divin->rowcount();
         if ($userexist==0) {

        $requete="INSERT INTO patient SET nom='$nom',prenom='$prenom',sexe='$sexe',date_naissance='$date_naissance',age='$age',adresse='$adresse',telephone='$telephone',email='$email',groupe_sanguin='$groupe_sanguin',etat_civil='$etat_civil',numero_dossier='$numero_dossier'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Enregistrement effectué avec succès!!!!")
                window.open('patient.php','_self')
            </script>
        <?php
         }else{
            ?>
            <script>
                alert("le numéro dossier est déjà pris!!!!")
                window.open('ajout-patient.php','_self')
            </script>
        <?php
         }
    }
//    Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];

    $requete="DELETE FROM patient WHERE id_patient='$id'";
    $req=$pdo->query($requete);
    ?>
    <script>
        alert("Suppression effectuée")
        window.open('../views/patient.php','_self')
    </script>
<?php
}
// modification
if (isset($_GET['id2'])) {
    $rech2=$_GET['id2'];
    $requete="SELECT * FROM patient WHERE id_patient='$rech2'";
    $req=$pdo->query($requete);
    $infirmierinfo=$req->fetch();

   if(isset($_POST['envoie2'])){   
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $sexe=$_POST['sexe'];
    $date_naissance=$_POST['date_naissance'];
    $age=$_POST['age'];
    $adresse=$_POST['adresse'];
    $telephone=$_POST['telephone'];
    $email=$_POST['email'];
    $groupe_sanguin=$_POST['groupe_sanguin'];
    $etat_civil=$_POST['etat_civil'];
    $numero_dossier=$_POST['numero_dossier'];

    $requete="UPDATE patient SET nom='$nom',prenom='$prenom',sexe='$sexe',date_naissance='$date_naissance',age='$age',adresse='$adresse',telephone='$telephone',email='$email',groupe_sanguin='$groupe_sanguin',etat_civil='$etat_civil',numero_dossier='$numero_dossier' WHERE id_patient='$rech2'";
    $req=$pdo->query($requete);
    ?>
        <script>
            alert("Modification effectuée avec succès!!!!")
            window.open('patient.php','_self')
        </script>
    <?php
   }
}