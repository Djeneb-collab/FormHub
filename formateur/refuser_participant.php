<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";

$participant_id = $_GET["participant_id"] ?? null;
$formation_id   = $_GET["formation_id"] ?? null;

if (!$participant_id || !$formation_id) {
    $_SESSION["flash_error"] = "❌ Paramètres manquants.";
    header("Location: mes_formations.php");
    exit;
}

$stmt = $pdo->prepare("UPDATE inscriptions SET status = 'refusé' WHERE participant_id = ? AND formation_id = ?");
$success = $stmt->execute([$participant_id, $formation_id]);

if ($success) {
    $_SESSION["flash_success"] = "❌ Le participant a été refusé avec succès.";
} else {
    $_SESSION["flash_error"] = "❌ Une erreur est survenue lors du refus.";
}

header("Location: liste_participants.php?formation_id=" . urlencode($formation_id));
exit;
