<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'participant') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

foreach ($_SESSION['panier'] as $formation_id) {

    $stmt = $pdo->prepare("
        INSERT INTO inscriptions (utilisateur_id, formation_id, date_inscription, status)
        VALUES (?, ?, NOW(), 'en attente')
    ");

    $stmt->execute([$user_id, $formation_id]);
}

unset($_SESSION['panier']); // vider le panier

header("Location: ../mes_formations.php?success=1");
exit;
