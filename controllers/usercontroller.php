<?php
session_start();
include '../model/connexion.php';

/* =======================================================
   🔐 AUTHENTIFICATION UTILISATEUR (formulaire de connexion)
   ======================================================= */
if (isset($_POST['envoie'])) {
    $matricule = htmlspecialchars(trim($_POST['matricule']));
    $mdp = trim($_POST['mdp']);

    if (!empty($matricule) && !empty($mdp)) {
        // Préparer la requête pour éviter les injections SQL
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = :matricule");
        $stmt->execute(['matricule' => $matricule]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            // Stockage dans la session
            $_SESSION['username'] = $user['nom_utilisateur'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['id'] = $user['id'];

            header('Location: index.php');
            exit;
        } else {
            $erreur = "❌ Matricule ou mot de passe incorrect !";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}


/* =======================================================
   👤 ENREGISTREMENT NOUVEL UTILISATEUR (formulaire add_user)
   ======================================================= */
if (isset($_POST['add_user'])) {
    // Nettoyage des champs
    $prenom       = htmlspecialchars(trim($_POST['prenom'] ?? ''));
    $nom          = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $matricule    = htmlspecialchars(trim($_POST['matricule'] ?? ''));
    $email        = htmlspecialchars(trim($_POST['email'] ?? ''));
    $telephone    = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $poste        = htmlspecialchars(trim($_POST['poste'] ?? ''));
    $date_emb     = htmlspecialchars(trim($_POST['date_embauche'] ?? ''));
    $role         = htmlspecialchars(trim($_POST['role'] ?? 'utilisateur'));
    $actif        = isset($_POST['actif']) ? intval($_POST['actif']) : 1;
    $mdp_plain    = $_POST['mdp'] ?? '';

    // Validation basique
    if (empty($matricule) || empty($mdp_plain)) {
        $erreur = "Veuillez renseigner au minimum le matricule et le mot de passe.";
    } else {
        // Vérifier si le matricule existe déjà
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE nom_utilisateur = :matricule");
        $check->execute(['matricule' => $matricule]);

        if ($check->rowCount() > 0) {
            $erreur = "⚠️ Ce matricule existe déjà dans le système.";
        } else {
            // Hash sécurisé du mot de passe (BCRYPT)
            $mdp_hache = password_hash($mdp_plain, PASSWORD_BCRYPT);

            // Insertion sécurisée avec requête préparée
            $insert = $pdo->prepare("
                INSERT INTO utilisateurs 
                (prenom, nom, nom_utilisateur, email, telephone, poste, date_embauche, mot_de_passe, role, actif, date_creation)
                VALUES 
                (:prenom, :nom, :matricule, :email, :telephone, :poste, :date_embauche, :mdp, :role, :actif, NOW())
            ");

            $ok = $insert->execute([
                'prenom'        => $prenom,
                'nom'           => $nom,
                'matricule'     => $matricule,
                'email'         => $email,
                'telephone'     => $telephone,
                'poste'         => $poste,
                'date_embauche' => $date_emb,
                'mdp'           => $mdp_hache,
                'role'          => $role,
                'actif'         => $actif
            ]);

            if ($ok) {
                $msg = "✅ Utilisateur enregistré avec succès !";
            } else {
                $erreur = "❌ Une erreur est survenue lors de l’enregistrement.";
            }
        }
    }
}
?>
