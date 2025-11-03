<?php
// Démarrage de la session uniquement si elle n'existe pas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérification du rôle
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: affectation.php");
    exit;
}