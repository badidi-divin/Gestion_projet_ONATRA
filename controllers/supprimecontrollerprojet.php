<?php
include '../model/connexion.php';

if (!isset($_GET['id'])) {
    header("Location: projets.php");
    exit;
}

$id = $_GET['id'];

// Supprimer le projet
$stmt = $pdo->prepare("DELETE FROM projets WHERE id_projet = :id");
$stmt->execute([':id' => $id]);

header("Location: projets.php");
exit;
?>
