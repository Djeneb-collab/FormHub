<?php
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../formations.php");
    exit;
}

$id = intval($_GET['id']);

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (!in_array($id, $_SESSION['panier'])) {
    $_SESSION['panier'][] = $id;
}

// Redirection vers le panier
header("Location: index.php");
exit;
