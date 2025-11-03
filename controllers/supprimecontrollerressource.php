<?php
include '../model/connexion.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    header("Location: ressources.php");
    exit;
}

$id = $_GET['id'];

// Préparer et exécuter la suppression
$stmt = $pdo->prepare("DELETE FROM ressources WHERE id_ressource = :id");
$stmt->execute([':id' => $id]);

// Rediriger vers la liste des ressources après suppression
header("Location: ressources.php");
exit;
?>
