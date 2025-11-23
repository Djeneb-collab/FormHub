<?php
session_start();

// Si l'utilisateur n'est pas connecté, on le redirige vers la page de login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
