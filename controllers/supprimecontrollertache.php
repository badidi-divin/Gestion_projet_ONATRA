<?php
include '../model/connexion.php';

// Vérification de l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: taches.php");
    exit;
}

$id_tache = intval($_GET['id']);

// Supprimer la tâche
$delete = $pdo->prepare("DELETE FROM taches WHERE id_tache = :id");
$delete->execute([':id' => $id_tache]);

// Redirection vers la liste des tâches
header("Location: taches.php");
exit;
?>
