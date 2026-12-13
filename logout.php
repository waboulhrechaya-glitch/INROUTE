<?php
session_start();

// Supprimer toutes les données de session
$_SESSION = array();

// Détruire la session
session_destroy();

// Rediriger vers la page Login
header("Location: login.php");
exit;
?>