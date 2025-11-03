<?php
include '../model/connexion.php';

// Vérifier si l'ID est passé en paramètre
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: suivi.php");
    exit;
}

$id_suivi = intval($_GET['id']);

// Supprimer le suivi
$stmt = $pdo->prepare("DELETE FROM suivis WHERE id_suivi = :id");
$stmt->execute([':id' => $id_suivi]);

// Rediriger vers la liste des suivis
header("Location: suivi.php");
exit;
?>
