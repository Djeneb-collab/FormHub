<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_admin.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $utilisateur_id = $_POST["utilisateur_id"] ?? null;
    $formation_id = $_POST["formation_id"] ?? null;

    if (!$utilisateur_id || !$formation_id) {
        $_SESSION["flash_error"] = "❌ Tous les champs sont obligatoires.";
        header("Location: inscrire_participant.php");
        exit;
    }

    // Vérifier si le participant est déjà inscrit
    $stmt = $pdo->prepare("SELECT id FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
    $stmt->execute([$utilisateur_id, $formation_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION["flash_error"] = "⚠️ Ce participant est déjà inscrit à cette formation.";
        header("Location: inscrire_participant.php");
        exit;
    }

    // Ajouter l’inscription
    $insert = $pdo->prepare("
        INSERT INTO inscriptions (utilisateur_id, formation_id, date_inscription, status)
        VALUES (?, ?, NOW(), 'en attente')
    ");
    if ($insert->execute([$utilisateur_id, $formation_id])) {
        $_SESSION["flash_success"] = "✅ Participant inscrit avec succès !";
    } else {
        $_SESSION["flash_error"] = "❌ Une erreur est survenue lors de l’inscription.";
    }

    header("Location: inscrire_participant.php");
    exit;
} else {
    header("Location: inscrire_participant.php");
    exit;
}
