<?php
include '../model/connexion.php';

// Vérifier si l'ID est fourni
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    // Préparer et exécuter la suppression
    $stmt = $pdo->prepare("DELETE FROM employes WHERE id_employe = :id");
    $stmt->execute([':id' => $id]);

    // Redirection vers la liste avec message (facultatif)
    header("Location: ../views/employes.php?msg=Employé supprimé avec succès");
    exit;
} else {
    // Redirection si ID manquant
    header("Location: ../views/employes.php?msg=ID invalide");
    exit;
}
