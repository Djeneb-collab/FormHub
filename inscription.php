<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'participant') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formation_id'])) {
    $formation_id = intval($_POST['formation_id']);
    $participant_id = $_SESSION['id']; // ou $_SESSION['participant_id'] selon la logique

    // Vérifie s’il est déjà inscrit
    $check = $pdo->prepare("SELECT * FROM inscriptions WHERE formation_id = ? AND participant_id = ?");
    $check->execute([$formation_id, $participant_id]);

    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO inscriptions (formation_id, participant_id, date_inscription, status) VALUES (?, ?, NOW(), 'en attente')");
        $stmt->execute([$formation_id, $participant_id]);
    }

    header("Location: formations.php?success=1");
    exit;
} else {
    header("Location: formations.php");
    exit;
}
