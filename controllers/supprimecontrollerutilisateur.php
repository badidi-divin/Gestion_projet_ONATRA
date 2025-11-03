<?php
include '../model/connexion.php';
session_start();

// Vérifier que l'utilisateur est admin pour supprimer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès refusé !");
}

// Vérifier si l'ID est passé
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../views/utilisateurs.php");
    exit;
}

$id = intval($_GET['id']);

try {
    // Supprimer l'utilisateur
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Redirection après suppression
    header("Location: ../views/utilisateurs.php?msg=Utilisateur+supprimé+avec+succès");
    exit;
} catch (PDOException $e) {
    // Gestion d'erreur
    echo "Erreur lors de la suppression : " . $e->getMessage();
    exit;
}
?>
