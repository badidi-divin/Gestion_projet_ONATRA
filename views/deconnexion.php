<?php
    // Deconnexion de la session utilisateurs
    session_start();
    session_unset();
    session_destroy();
    // Retour à la page login
    header("location:login.php");