<?php
include '../model/connexion.php'; // Connexion PDO

// Fonction générique de comptage
function countRows($table, $where = "") {
    global $pdo;
    $sql = "SELECT COUNT(*) FROM $table";
    if ($where != "") {
        $sql .= " WHERE $where";
    }
    return $pdo->query($sql)->fetchColumn();
}

$totalMedecins = countRows("medecin");
$totalInfirmiers = countRows("infirmier");
$totalEquipes = countRows("equipe");
$totalPatients = countRows("patient");

$totalCritique = countRows("triage", "etat_patient = 'Critique'");
$totalTransfere   = countRows("triage", "etat_patient = 'Transférer'");
$totalobservation   = countRows("triage", "etat_patient = 'Observation'");
$totalGrave       = countRows("triage", "etat_patient = 'Stabilisé'");
