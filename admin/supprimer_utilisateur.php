<?php
session_start();
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success_message'] = "✅ Utilisateur supprimé avec succès.";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "❌ Erreur lors de la suppression : " . $e->getMessage();
    }
}

header("Location: utilisateurs.php");
exit;
