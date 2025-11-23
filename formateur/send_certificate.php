<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";
require_once "../includes/send_mail.php";

// ✅ Récupération sécurisée des paramètres
$utilisateur_id = $_GET["utilisateur_id"] ?? null;
$formation_id   = $_GET["formation_id"] ?? null;

if (!$utilisateur_id || !$formation_id) {
    $_SESSION["flash_error"] = "❌ Paramètres manquants.";
    header("Location: certificats_emis.php");
    exit;
}

// ✅ Vérifie si le certificat existe pour ce participant et cette formation
$stmt = $pdo->prepare("
    SELECT token_certificat 
    FROM inscriptions 
    WHERE utilisateur_id = ? AND formation_id = ? AND status = 'validé'
");
$stmt->execute([$utilisateur_id, $formation_id]);
$inscription = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inscription || !$inscription["token_certificat"]) {
    $_SESSION["flash_error"] = "❌ Le certificat n'existe pas encore.";
    header("Location: certificats_emis.php");
    exit;
}

$token = $inscription["token_certificat"];
$verification_url = "http://localhost/formaHub/verify.php?id=$utilisateur_id&formation=$formation_id&token=$token";

// ✅ Récupère les infos du participant
$stmt = $pdo->prepare("SELECT email, nom FROM users WHERE id = ?");
$stmt->execute([$utilisateur_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION["flash_error"] = "❌ Participant introuvable.";
    header("Location: certificats_emis.php");
    exit;
}

// ✅ Envoi de l'email
$sent = sendCertificateEmail($user["email"], $user["nom"], $verification_url);

if ($sent) {
    $_SESSION["flash_success"] = "✅ Certificat envoyé à " . htmlspecialchars($user["email"]) . ".";
} else {
    $_SESSION["flash_error"] = "❌ Erreur lors de l'envoi de l'e-mail.";
}

header("Location: certificats_emis.php");
exit;
