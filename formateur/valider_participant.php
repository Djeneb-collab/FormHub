<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";

$participant_id = $_GET["participant_id"] ?? null;
$formation_id = $_GET["formation_id"] ?? null;

if (!$participant_id || !$formation_id) {
    $_SESSION["flash_error"] = "❌ Paramètres manquants.";
    header("Location: mes_formations.php");
    exit;
}

$token = bin2hex(random_bytes(16));

$stmt = $pdo->prepare("UPDATE inscriptions SET status = 'validé', token_certificat = ? WHERE participant_id = ? AND formation_id = ?");
$success = $stmt->execute([$token, $participant_id, $formation_id]);

if ($success) {
    $_SESSION["flash_success"] = "✅ Participant validé et certificat généré.";
} else {
    $_SESSION["flash_error"] = "❌ Erreur lors de la validation.";
}

header("Location: mes_formations.php");
exit;
